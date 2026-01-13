<?php

namespace App\Services\DailyWork;

use App\Models\DailyWork\PerformanceReview;
use App\Models\DailyWork\DailyWork;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class PerformanceReviewService
{
    /**
     * Get paginated reviews with filters and role-based access
     */
    public function getReviews(array $filters = [])
    {
        $query = PerformanceReview::query()
            ->with(['user', 'reviewer'])
            ->latest();

        // Apply role-based filtering
        $this->applyRoleBasedFiltering($query);

        // Apply additional filters
        $this->applyFilters($query, $filters);

        return $query->paginate(20);
    }

    /**
     * Get reviews summary
     */
    public function getReviewsSummary(array $filters = [])
    {
        $query = PerformanceReview::query();

        // Apply role-based filtering
        $this->applyRoleBasedFiltering($query);

        // Apply additional filters
        $this->applyFilters($query, $filters);

        $totalReviews = $query->count();
        $avgScore = $query->avg('supervisor_score');
        $reviewsByStatus = $query->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'total_reviews' => $totalReviews,
            'average_score' => round($avgScore, 2),
            'reviews_by_status' => $reviewsByStatus,
        ];
    }

    /**
     * Create new performance review
     */
    public function createReview(array $data)
    {
        $data['reviewer_id'] = Auth::id();

        // Auto-calculate score if not provided
        if (!isset($data['performance_score'])) {
            $data['performance_score'] = $this->calculatePerformanceScore($data['user_id'], $data);
        }

        return PerformanceReview::create($data);
    }

    /**
     * Update performance review
     */
    public function updateReview(PerformanceReview $review, array $data)
    {
        $review->update($data);
        return $review->fresh();
    }

    /**
     * Delete performance review
     */
    public function deleteReview(PerformanceReview $review)
    {
        return $review->delete();
    }

    /**
     * Get user performance metrics
     */
    public function getUserPerformanceMetrics(int $userId, ?string $periodFrom = null, ?string $periodTo = null)
    {
        $periodFrom = $periodFrom ? Carbon::parse($periodFrom) : Carbon::now()->subMonth();
        $periodTo = $periodTo ? Carbon::parse($periodTo) : Carbon::now();

        // Get daily work statistics
        $dailyWorkStats = DailyWork::where('user_id', $userId)
            ->whereBetween('work_date', [$periodFrom, $periodTo])
            ->selectRaw('
                count(*) as total_entries,
                sum(hours_worked) as total_hours,
                avg(hours_worked) as avg_hours_per_day,
                sum(case when status = "approved" then 1 else 0 end) as approved_entries,
                sum(case when status = "rejected" then 1 else 0 end) as rejected_entries
            ')
            ->first();

        // Get task completion stats
        $taskStats = DailyWork::where('user_id', $userId)
            ->whereBetween('work_date', [$periodFrom, $periodTo])
            ->whereNotNull('task_id')
            ->with('task')
            ->get()
            ->groupBy('task.status')
            ->map->count();

        // Get review scores
        $reviewStats = PerformanceReview::where('user_id', $userId)
            ->whereBetween('created_at', [$periodFrom, $periodTo])
            ->selectRaw('
                avg(supervisor_score) as avg_score,
                count(*) as total_reviews,
                status
            ')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return [
            'daily_work' => [
                'total_entries' => $dailyWorkStats->total_entries ?? 0,
                'total_hours' => $dailyWorkStats->total_hours ?? 0,
                'avg_hours_per_day' => round($dailyWorkStats->avg_hours_per_day ?? 0, 2),
                'approval_rate' => $dailyWorkStats->total_entries > 0 
                    ? round(($dailyWorkStats->approved_entries / $dailyWorkStats->total_entries) * 100, 2)
                    : 0,
            ],
            'tasks' => $taskStats->toArray(),
            'reviews' => $reviewStats->toArray(),
            'period' => [
                'from' => $periodFrom->toDateString(),
                'to' => $periodTo->toDateString(),
            ]
        ];
    }

    /**
     * Generate auto review based on user's work performance
     */
    public function generateAutoReview(int $userId, string $periodFrom, string $periodTo, string $reviewType)
    {
        $metrics = $this->getUserPerformanceMetrics($userId, $periodFrom, $periodTo);
        
        $score = $this->calculatePerformanceScore($userId, [
            'period_from' => $periodFrom,
            'period_to' => $periodTo,
        ]);

        $comments = $this->generateAutoComments($metrics);

        return $this->createReview([
            'user_id' => $userId,
            'review_type' => $reviewType,
            'review_date' => Carbon::now(),
            'period_from' => $periodFrom,
            'period_to' => $periodTo,
            'performance_score' => $score,
            'comments' => $comments,
            'auto_generated' => true,
        ]);
    }

    /**
     * Get performance trends
     */
    public function getPerformanceTrends(?int $userId = null, ?string $periodFrom = null, ?string $periodTo = null, ?string $reviewType = null)
    {
        $periodFrom = $periodFrom ? Carbon::parse($periodFrom) : Carbon::now()->subMonths(6);
        $periodTo = $periodTo ? Carbon::parse($periodTo) : Carbon::now();

        $query = PerformanceReview::query()
            ->whereBetween('review_date', [$periodFrom, $periodTo]);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($reviewType) {
            $query->where('review_type', $reviewType);
        }

        // Apply role-based filtering
        $this->applyRoleBasedFiltering($query);

        $trends = $query->selectRaw('
                DATE(review_date) as date,
                avg(performance_score) as avg_score,
                count(*) as review_count
            ')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return $trends->map(function ($trend) {
            return [
                'date' => $trend->date,
                'avg_score' => round($trend->avg_score, 2),
                'review_count' => $trend->review_count,
            ];
        });
    }

    /**
     * Apply role-based filtering to query
     */
    private function applyRoleBasedFiltering(Builder $query)
    {
        $user = Auth::user();

        if ($user->role === 'User') {
            // Users can only see their own reviews
            $query->where('user_id', $user->id);
        }
        // Supervisors and Admins can see all reviews (no additional filtering)
    }

    /**
     * Apply additional filters to query
     */
    private function applyFilters(Builder $query, array $filters)
    {
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['period_from'])) {
            $query->whereDate('created_at', '>=', $filters['period_from']);
        }

        if (!empty($filters['period_to'])) {
            $query->whereDate('created_at', '<=', $filters['period_to']);
        }
    }

    /**
     * Calculate performance score based on metrics
     */
    private function calculatePerformanceScore(int $userId, array $reviewData)
    {
        $periodFrom = $reviewData['period_from'] ?? Carbon::now()->subWeek();
        $periodTo = $reviewData['period_to'] ?? Carbon::now();

        $metrics = $this->getUserPerformanceMetrics($userId, $periodFrom, $periodTo);

        $score = 5.0; // Start with base score

        // Adjust based on work consistency
        $totalEntries = $metrics['daily_work']['total_entries'];
        $expectedEntries = Carbon::parse($periodFrom)->diffInWeekdays(Carbon::parse($periodTo));
        
        if ($expectedEntries > 0) {
            $consistencyRate = min($totalEntries / $expectedEntries, 1.0);
            $score += ($consistencyRate - 0.8) * 2; // Bonus/penalty for consistency
        }

        // Adjust based on approval rate
        $approvalRate = $metrics['daily_work']['approval_rate'] / 100;
        $score += ($approvalRate - 0.8) * 2; // Bonus/penalty for approval rate

        // Adjust based on average hours
        $avgHours = $metrics['daily_work']['avg_hours_per_day'];
        if ($avgHours >= 8) {
            $score += 1;
        } elseif ($avgHours < 6) {
            $score -= 1;
        }

        // Ensure score is within valid range
        return max(1, min(10, round($score, 1)));
    }

    /**
     * Generate auto comments based on metrics
     */
    private function generateAutoComments(array $metrics)
    {
        $comments = [];

        // Work consistency
        $totalEntries = $metrics['daily_work']['total_entries'];
        $avgHours = $metrics['daily_work']['avg_hours_per_day'];
        $approvalRate = $metrics['daily_work']['approval_rate'];

        if ($totalEntries > 20) {
            $comments[] = "Excellent work consistency with {$totalEntries} daily work entries.";
        } elseif ($totalEntries < 10) {
            $comments[] = "Work consistency needs improvement. Only {$totalEntries} entries recorded.";
        }

        if ($avgHours >= 8) {
            $comments[] = "Good dedication with average {$avgHours} hours per day.";
        } elseif ($avgHours < 6) {
            $comments[] = "Consider increasing daily work hours (current average: {$avgHours}).";
        }

        if ($approvalRate >= 90) {
            $comments[] = "Excellent work quality with {$approvalRate}% approval rate.";
        } elseif ($approvalRate < 70) {
            $comments[] = "Work quality needs attention. Current approval rate: {$approvalRate}%.";
        }

        return implode(' ', $comments);
    }
}