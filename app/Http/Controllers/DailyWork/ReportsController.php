<?php

namespace App\Http\Controllers\DailyWork;

use App\Http\Controllers\Controller;
use App\Services\DailyWork\DailyWorkService;
use App\Services\DailyWork\TaskService;
use App\Services\DailyWork\PerformanceReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportsController extends Controller
{
    protected $dailyWorkService;
    protected $taskService;
    protected $performanceReviewService;

    public function __construct(
        DailyWorkService $dailyWorkService,
        TaskService $taskService,
        PerformanceReviewService $performanceReviewService
    ) {
        $this->dailyWorkService = $dailyWorkService;
        $this->taskService = $taskService;
        $this->performanceReviewService = $performanceReviewService;
    }

    /**
     * Show main reports dashboard
     */
    public function index()
    {
        // Check if user can view reports (Super Admin bypass included in User model)
        if (!Auth::user()->isSuperAdmin() && Auth::user()->hasRole('User')) {
            abort(403, 'Access denied. Only Supervisors and Admins can view reports.');
        }

        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        // Get summary statistics
        $todayStats = $this->getDailyWorkStats($today, $today);
        $weekStats = $this->getDailyWorkStats($thisWeek, $today);
        $monthStats = $this->getDailyWorkStats($thisMonth, $today);

        // Get task statistics
        $taskStats = $this->getTaskStats();

        // Get performance review statistics
        $performanceStats = $this->getPerformanceStats();

        return view('daily_work.reports.index', compact(
            'todayStats',
            'weekStats',
            'monthStats',
            'taskStats',
            'performanceStats'
        ));
    }

    /**
     * Show daily work report
     */
    public function dailyWorkReport(Request $request)
    {
        // Check authorization (Super Admin bypass included)
        if (!Auth::user()->isSuperAdmin() && Auth::user()->hasRole('User')) {
            abort(403, 'Access denied.');
        }

        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'user_id' => 'nullable|integer|exists:users,id',
            'order_id' => 'nullable|integer|exists:order_master,id',
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        $fromDate = $request->from_date ? Carbon::parse($request->from_date) : Carbon::now()->subWeek();
        $toDate = $request->to_date ? Carbon::parse($request->to_date) : Carbon::now();

        $filters = array_filter([
            'from_date' => $fromDate->toDateString(),
            'to_date' => $toDate->toDateString(),
            'user_id' => $request->user_id,
            'order_id' => $request->order_id,
            'status' => $request->status,
        ]);

        $dailyWorks = $this->dailyWorkService->getDailyWorks($filters);
        $summary = $this->dailyWorkService->getDailyWorksSummary($filters);

        // Additional statistics
        $userProductivity = $this->getUserProductivityStats($filters);
        $dailyTrends = $this->getDailyTrends($filters);

        return view('daily_work.reports.daily_work', compact(
            'dailyWorks',
            'summary',
            'userProductivity',
            'dailyTrends',
            'filters'
        ));
    }

    /**
     * Show task report
     */
    public function taskReport(Request $request)
    {
        // Check authorization (Super Admin bypass included)
        if (!Auth::user()->isSuperAdmin() && Auth::user()->hasRole('User')) {
            abort(403, 'Access denied.');
        }

        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'order_id' => 'nullable|integer|exists:order_master,id',
            'assigned_to' => 'nullable|integer|exists:users,id',
            'status' => 'nullable|in:pending,in_progress,completed',
        ]);

        $filters = array_filter([
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'order_id' => $request->order_id,
            'assigned_to' => $request->assigned_to,
            'status' => $request->status,
        ]);

        $tasks = $this->taskService->getTasks($filters);
        $summary = $this->taskService->getTasksSummary($filters);

        // Task completion trends
        $completionTrends = $this->getTaskCompletionTrends($filters);

        return view('daily_work.reports.tasks', compact(
            'tasks',
            'summary',
            'completionTrends',
            'filters'
        ));
    }

    /**
     * Show performance report
     */
    public function performanceReport(Request $request)
    {
        // Check authorization (Super Admin bypass included)
        if (!Auth::user()->isSuperAdmin() && Auth::user()->hasRole('User')) {
            abort(403, 'Access denied.');
        }

        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'user_id' => 'nullable|integer|exists:users,id',
            'review_type' => 'nullable|in:daily,weekly,monthly',
        ]);

        $filters = array_filter([
            'period_from' => $request->from_date,
            'period_to' => $request->to_date,
            'user_id' => $request->user_id,
            'review_type' => $request->review_type,
        ]);

        $reviews = $this->performanceReviewService->getReviews($filters);
        $summary = $this->performanceReviewService->getReviewsSummary($filters);

        // Performance trends
        $performanceTrends = $this->performanceReviewService->getPerformanceTrends(
            $request->user_id,
            $request->from_date,
            $request->to_date,
            $request->review_type
        );

        return view('daily_work.reports.performance', compact(
            'reviews',
            'summary',
            'performanceTrends',
            'filters'
        ));
    }

    /**
     * Export daily work report to Excel
     */
    public function exportDailyWork(Request $request)
    {
        // Check authorization (Super Admin bypass included)
        if (!Auth::user()->isSuperAdmin() && Auth::user()->hasRole('User')) {
            abort(403, 'Access denied.');
        }

        // This would typically use Laravel Excel or similar package
        // For now, return CSV format
        
        $filters = array_filter([
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'user_id' => $request->user_id,
            'order_id' => $request->order_id,
            'status' => $request->status,
        ]);

        $dailyWorks = $this->dailyWorkService->getDailyWorks($filters, false); // Get all without pagination

        $filename = 'daily_work_report_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($dailyWorks) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'Date',
                'User',
                'Order',
                'Task',
                'Hours Worked',
                'Work Description',
                'Status',
                'Approved By',
                'Approved At',
            ]);

            // Data rows
            foreach ($dailyWorks as $work) {
                fputcsv($file, [
                    $work->work_date,
                    $work->user->name,
                    $work->order ? $work->order->style_number_name : 'N/A',
                    $work->task ? $work->task->name : 'N/A',
                    $work->hours_worked,
                    $work->work_description,
                    ucfirst($work->status),
                    $work->approvedBy ? $work->approvedBy->name : 'N/A',
                    $work->approved_at ? $work->approved_at->format('Y-m-d H:i') : 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get daily work statistics for date range
     */
    private function getDailyWorkStats(Carbon $fromDate, Carbon $toDate)
    {
        $filters = [
            'from_date' => $fromDate->toDateString(),
            'to_date' => $toDate->toDateString(),
        ];

        return $this->dailyWorkService->getDailyWorksSummary($filters);
    }

    /**
     * Get task statistics
     */
    private function getTaskStats()
    {
        return $this->taskService->getTasksSummary();
    }

    /**
     * Get performance statistics
     */
    private function getPerformanceStats()
    {
        return $this->performanceReviewService->getReviewsSummary();
    }

    /**
     * Get user productivity statistics
     */
    private function getUserProductivityStats(array $filters)
    {
        // This would calculate productivity metrics per user
        // For now, return basic structure
        return [
            'most_productive_user' => null,
            'average_hours_per_user' => 0,
            'total_users_active' => 0,
        ];
    }

    /**
     * Get daily trends for chart display
     */
    private function getDailyTrends(array $filters)
    {
        // This would calculate daily work trends over time
        // For now, return empty array
        return [];
    }

    /**
     * Get task completion trends
     */
    private function getTaskCompletionTrends(array $filters)
    {
        // This would calculate task completion trends
        // For now, return empty array
        return [];
    }
}