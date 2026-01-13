<?php

namespace App\Models\DailyWork;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'review_year',
        'review_month',
        'total_hours_logged',
        'total_tasks_completed',
        'total_work_days',
        'avg_daily_hours',
        'supervisor_score',
        'supervisor_comments',
        'status',
        'reviewed_by',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'review_year' => 'integer',
        'review_month' => 'integer',
        'total_hours_logged' => 'decimal:2',
        'total_tasks_completed' => 'integer',
        'total_work_days' => 'integer',
        'avg_daily_hours' => 'decimal:2',
        'supervisor_score' => 'decimal:2',
        'submitted_at' => 'datetime'
    ];

    /**
     * Get the user being reviewed
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the supervisor who reviewed
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the user who created this review
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this review
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope for specific year
     */
    public function scopeForYear($query, $year)
    {
        return $query->where('review_year', $year);
    }

    /**
     * Scope for specific month
     */
    public function scopeForMonth($query, $month)
    {
        return $query->where('review_month', $month);
    }

    /**
     * Scope for specific period
     */
    public function scopeForPeriod($query, $year, $month)
    {
        return $query->where('review_year', $year)->where('review_month', $month);
    }

    /**
     * Scope for specific user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Check if review is editable
     */
    public function isEditable(): bool
    {
        return $this->status !== 'locked';
    }

    /**
     * Check if review can be submitted
     */
    public function canBeSubmitted(): bool
    {
        return $this->status === 'draft' && $this->supervisor_score !== null;
    }

    /**
     * Submit the review
     */
    public function submit(): bool
    {
        if (!$this->canBeSubmitted()) {
            return false;
        }

        $this->status = 'submitted';
        $this->submitted_at = now();
        $this->updated_by = auth()->id();
        
        return $this->save();
    }

    /**
     * Lock the review
     */
    public function lock(): bool
    {
        if ($this->status !== 'submitted') {
            return false;
        }

        $this->status = 'locked';
        $this->updated_by = auth()->id();
        
        return $this->save();
    }

    /**
     * Calculate metrics from daily work data
     */
    public function calculateMetrics(): void
    {
        $startDate = now()->setYear($this->review_year)->setMonth($this->review_month)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $dailyWorks = DailyWork::forUser($this->user_id)
            ->approved()
            ->forDateRange($startDate, $endDate)
            ->get();

        $this->total_hours_logged = $dailyWorks->sum('hours_spent');
        $this->total_work_days = $dailyWorks->groupBy('work_date')->count();
        
        // Count completed tasks in the period
        $completedTasks = $dailyWorks->groupBy('task_id')
            ->map(function ($works) {
                return $works->first()->task;
            })
            ->filter(function ($task) {
                return $task && $task->isCompleted();
            })
            ->count();
        
        $this->total_tasks_completed = $completedTasks;
        $this->avg_daily_hours = $this->total_work_days > 0 
            ? $this->total_hours_logged / $this->total_work_days 
            : 0;
        
        $this->save();
    }

    /**
     * Get review period name
     */
    public function getPeriodName(): string
    {
        $monthName = date('F', mktime(0, 0, 0, $this->review_month, 1));
        return "{$monthName} {$this->review_year}";
    }

    /**
     * Get performance grade based on supervisor score
     */
    public function getPerformanceGrade(): string
    {
        if ($this->supervisor_score === null) {
            return 'N/A';
        }

        return match(true) {
            $this->supervisor_score >= 90 => 'Excellent',
            $this->supervisor_score >= 80 => 'Good',
            $this->supervisor_score >= 70 => 'Satisfactory',
            $this->supervisor_score >= 60 => 'Needs Improvement',
            default => 'Poor'
        };
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'draft' => 'bg-secondary',
            'submitted' => 'bg-warning',
            'locked' => 'bg-success',
            default => 'bg-secondary'
        };
    }
}