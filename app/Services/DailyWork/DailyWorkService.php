<?php

namespace App\Services\DailyWork;

use App\Models\DailyWork\DailyWork;
use App\Models\DailyWork\Task;
use App\Models\DailyWork\PerformanceReview;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class DailyWorkService
{
    /**
     * Get daily works for a user with filters and pagination
     */
    public function getDailyWorks(array $filters = []): LengthAwarePaginator
    {
        $query = DailyWork::with([
            'task:id,name,order_id,status', 
            'task.order:id,style_number_name,po_number', 
            'order:id,style_number_name,po_number',
            'user:id,full_name,name', 
            'approver:id,full_name,name'
        ])
            ->select('id', 'task_id', 'user_id', 'order_id', 'work_date', 'work_description', 'hours_spent', 'status', 'remarks', 'rejection_reason', 'approved_by', 'approved_at', 'created_at')
            ->orderByDesc('work_date')
            ->orderByDesc('created_at');

        // Apply filters
        if (!empty($filters['user_id'])) {
            $query->forUser($filters['user_id']);
        }

        if (!empty($filters['status'])) {
            $query->withStatus($filters['status']);
        }

        if (!empty($filters['start_date'])) {
            $query->where('work_date', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->where('work_date', '<=', $filters['end_date']);
        }

        if (!empty($filters['task_id'])) {
            $query->where('task_id', $filters['task_id']);
        }

        return $query->paginate(15);
    }

    /**
     * Create a new daily work entry
     */
    public function createDailyWork(array $data): DailyWork
    {
        // Validate business rules
        $this->validateDailyWorkRules($data);

        $dailyWork = new DailyWork($data);
        $dailyWork->created_by = auth()->id();
        $dailyWork->updated_by = auth()->id();
        $dailyWork->save();

        return $dailyWork;
    }

    /**
     * Update a daily work entry
     */
    public function updateDailyWork(DailyWork $dailyWork, array $data): DailyWork
    {
        // Check if editable
        if (!$dailyWork->isEditable()) {
            throw new \Exception('This daily work entry cannot be edited.');
        }

        // Validate business rules
        $this->validateDailyWorkRules($data, $dailyWork->id);

        $dailyWork->fill($data);
        $dailyWork->updated_by = auth()->id();
        $dailyWork->save();

        return $dailyWork;
    }

    /**
     * Submit daily work for approval
     */
    public function submitDailyWork(DailyWork $dailyWork): bool
    {
        if (!$dailyWork->canBeSubmitted()) {
            throw new \Exception('This daily work entry cannot be submitted.');
        }

        return $dailyWork->submit();
    }

    /**
     * Approve daily work
     */
    public function approveDailyWork(DailyWork $dailyWork, ?string $remarks = null): bool
    {
        if (!$dailyWork->canBeApproved()) {
            throw new \Exception('This daily work entry cannot be approved.');
        }

        return $dailyWork->approve($remarks);
    }

    /**
     * Reject daily work
     */
    public function rejectDailyWork(DailyWork $dailyWork, string $reason): bool
    {
        if (!$dailyWork->canBeApproved()) {
            throw new \Exception('This daily work entry cannot be rejected.');
        }

        return $dailyWork->reject($reason);
    }

    /**
     * Validate daily work business rules
     */
    private function validateDailyWorkRules(array $data, ?int $excludeId = null): void
    {
        // If task_id is provided, validate task
        if (!empty($data['task_id'])) {
            $task = Task::find($data['task_id']);
            if (!$task) {
                throw new \Exception('Task not found.');
            }

            // Check if task allows new work
            if (!$task->allowsNewWork()) {
                throw new \Exception('This task does not allow new work entries.');
            }
        }

        // Check for duplicate entry (based on user, order and work date)
        $query = DailyWork::where('user_id', $data['user_id'])
            ->where('order_id', $data['order_id'])
            ->where('work_date', $data['work_date']);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        if ($query->exists()) {
            throw new \Exception('A work entry already exists for this order on this date.');
        }

        // Validate work date (no future dates)
        $workDate = Carbon::parse($data['work_date']);
        if ($workDate->isFuture()) {
            throw new \Exception('Work date cannot be in the future.');
        }

        // Validate hours spent (allow 0 for initial entries, will be updated later)
        if (isset($data['hours_spent']) && ($data['hours_spent'] < 0 || $data['hours_spent'] > 24)) {
            throw new \Exception('Hours spent must be between 0 and 24 hours.');
        }
    }

    /**
     * Get pending approvals for supervisor
     */
    public function getPendingApprovals(): Collection
    {
        return DailyWork::with(['task.order', 'user'])
            ->pendingApproval()
            ->orderBy('work_date')
            ->get();
    }

    /**
     * Get user daily work summary for a period
     */
    public function getUserDailySummary(int $userId, string $startDate, string $endDate): array
    {
        $dailyWorks = DailyWork::forUser($userId)
            ->forDateRange($startDate, $endDate)
            ->approved()
            ->get();

        return [
            'total_hours' => $dailyWorks->sum('hours_spent'),
            'total_days' => $dailyWorks->groupBy('work_date')->count(),
            'avg_daily_hours' => $dailyWorks->groupBy('work_date')->count() > 0 
                ? $dailyWorks->sum('hours_spent') / $dailyWorks->groupBy('work_date')->count() 
                : 0,
            'tasks_worked_on' => $dailyWorks->groupBy('task_id')->count(),
            'daily_breakdown' => $dailyWorks->groupBy('work_date')->map(function ($works) {
                return [
                    'hours' => $works->sum('hours_spent'),
                    'tasks_count' => $works->count(),
                ];
            }),
        ];
    }

    /**
     * Get order-wise effort report
     */
    public function getOrderEffortReport(array $filters = []): Collection
    {
        $query = DailyWork::with(['task.order', 'user'])
            ->approved();

        // Apply filters
        if (!empty($filters['start_date'])) {
            $query->where('work_date', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->where('work_date', '<=', $filters['end_date']);
        }

        if (!empty($filters['order_id'])) {
            $query->whereHas('task', function ($q) use ($filters) {
                $q->where('order_id', $filters['order_id']);
            });
        }

        $dailyWorks = $query->get();

        // Group by order and calculate totals
        return $dailyWorks->groupBy('task.order_id')->map(function ($works, $orderId) {
            $order = $works->first()->task->order;
            
            return [
                'order' => $order,
                'total_hours' => $works->sum('hours_spent'),
                'total_users' => $works->groupBy('user_id')->count(),
                'total_tasks' => $works->groupBy('task_id')->count(),
                'users_breakdown' => $works->groupBy('user_id')->map(function ($userWorks) {
                    return [
                        'user' => $userWorks->first()->user,
                        'hours' => $userWorks->sum('hours_spent'),
                        'tasks' => $userWorks->groupBy('task_id')->count(),
                    ];
                }),
                'tasks_breakdown' => $works->groupBy('task_id')->map(function ($taskWorks) {
                    return [
                        'task' => $taskWorks->first()->task,
                        'hours' => $taskWorks->sum('hours_spent'),
                        'users' => $taskWorks->groupBy('user_id')->count(),
                    ];
                }),
            ];
        })->values();
    }

    /**
     * Bulk approve daily works
     */
    public function bulkApprove(array $dailyWorkIds, ?string $remarks = null): int
    {
        $approved = 0;
        
        foreach ($dailyWorkIds as $id) {
            $dailyWork = DailyWork::find($id);
            if ($dailyWork && $dailyWork->canBeApproved()) {
                if ($dailyWork->approve($remarks)) {
                    $approved++;
                }
            }
        }

        return $approved;
    }

    /**
     * Bulk reject daily works
     */
    public function bulkReject(array $dailyWorkIds, string $reason): int
    {
        $rejected = 0;
        
        foreach ($dailyWorkIds as $id) {
            $dailyWork = DailyWork::find($id);
            if ($dailyWork && $dailyWork->canBeApproved()) {
                if ($dailyWork->reject($reason)) {
                    $rejected++;
                }
            }
        }

        return $rejected;
    }

    /**
     * Get daily works summary for reports
     */
    public function getDailyWorksSummary(array $filters = []): array
    {
        $query = DailyWork::with(['user', 'task']);

        // Apply filters
        if (!empty($filters['start_date'])) {
            $query->where('work_date', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->where('work_date', '<=', $filters['end_date']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $dailyWorks = $query->get();
        
        $totalEntries = $dailyWorks->count();
        $approvedEntries = $dailyWorks->where('status', 'approved')->count();
        $approvalRate = $totalEntries > 0 ? round(($approvedEntries / $totalEntries) * 100, 1) : 0;

        return [
            'total_entries' => $totalEntries,
            'total_hours' => $dailyWorks->sum('hours_spent'),
            'avg_hours_per_entry' => $dailyWorks->avg('hours_spent') ?? 0,
            'approved_entries' => $approvedEntries,
            'approval_rate' => $approvalRate,
            'by_status' => $dailyWorks->groupBy('status')->map->count(),
            'by_user' => $dailyWorks->groupBy('user.full_name')->map->count(),
            'by_date' => $dailyWorks->groupBy('work_date')->map->count(),
            'recent_entries' => $dailyWorks->take(10),
        ];
    }
}