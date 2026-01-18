<?php

namespace App\Services\DailyWork;

use App\Models\DailyWork\Task;
use App\Models\OrderMaster;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class TaskService
{
    /**
     * Get tasks with filters and optimized queries
     */
    public function getTasks(array $filters = []): Collection
    {
        $query = Task::query()
            ->with(['order:id,style_number_name,status', 'assignedTo:id,full_name', 'creator:id,full_name'])
            ->select(['id', 'order_id', 'name', 'status', 'priority', 'assigned_to', 'created_by', 'created_at', 'estimated_hours', 'actual_hours'])
            ->orderByDesc('created_at');

        // Apply filters efficiently
        $this->applyTaskFilters($query, $filters);

        return $query->get();
    }

    /**
     * Apply filters to task query
     */
    private function applyTaskFilters($query, array $filters): void
    {
        if (!empty($filters['order_id'])) {
            $query->where('order_id', $filters['order_id']);
        }

        if (!empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['active_orders_only'])) {
            $query->whereHas('order', fn($q) => $q->whereNull('closed_at'));
        }
    }

    /**
     * Create a new task with validation
     */
    public function createTask(array $data): Task
    {
        return DB::transaction(function () use ($data) {
            // Validate order exists and is active
            $order = OrderMaster::select('id', 'closed_at', 'status')
                ->find($data['order_id']);
            
            if (!$order) {
                throw new \Exception('Order not found.');
            }

            if ($order->closed_at) {
                throw new \Exception('Cannot create task for closed order.');
            }

            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();

            return Task::create($data);
        });
    }

    /**
     * Update a task with business logic validation
     */
    public function updateTask(Task $task, array $data): Task
    {
        return DB::transaction(function () use ($task, $data) {
            // Prevent order change if task has daily work
            if (isset($data['order_id']) && $data['order_id'] != $task->order_id) {
                if ($task->dailyWorks()->exists()) {
                    throw new \Exception('Cannot change order for task with existing work entries.');
                }
            }

            $data['updated_by'] = auth()->id();
            $task->update($data);

            return $task->fresh();
        });
    }

    /**
     * Complete a task
     */
    public function completeTask(Task $task): bool
    {
        if ($task->status === 'completed') {
            return true;
        }

        $task->status = 'completed';
        $task->updated_by = auth()->id();
        
        return $task->save();
    }

    /**
     * Get tasks for specific order
     */
    public function getTasksForOrder(int $orderId): Collection
    {
        return Task::where('order_id', $orderId)
            ->with(['assignedTo', 'dailyWorks'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Get available tasks for daily work (active orders, not completed)
     */
    public function getAvailableTasksForUser(?int $userId = null): Collection
    {
        $query = Task::forActiveOrders()
            ->where('status', '!=', 'completed')
            ->with(['order:id,order_summary', 'assignedTo:id,full_name'])
            ->select('id', 'name', 'status', 'order_id', 'assigned_to', 'created_at')
            ->orderBy('name');

        // If user specified, filter by assigned tasks or unassigned tasks
        if ($userId) {
            $query->where(function ($q) use ($userId) {
                $q->where('assigned_to', $userId)
                  ->orWhereNull('assigned_to');
            });
        }

        return $query->get();
    }

    /**
     * Assign task to user
     */
    public function assignTask(Task $task, int $userId): bool
    {
        // Validate user exists
        $user = User::find($userId);
        if (!$user) {
            throw new \Exception('User not found.');
        }

        $task->assigned_to = $userId;
        $task->updated_by = auth()->id();
        
        return $task->save();
    }

    /**
     * Unassign task
     */
    public function unassignTask(Task $task): bool
    {
        $task->assigned_to = null;
        $task->updated_by = auth()->id();
        
        return $task->save();
    }

    /**
     * Get task progress summary
     */
    public function getTaskProgressSummary(Task $task): array
    {
        $approvedWorks = $task->approvedDailyWorks()->get();
        
        return [
            'total_approved_hours' => $approvedWorks->sum('hours_spent'),
            'estimated_hours' => $task->estimated_hours,
            'completion_percentage' => $task->getCompletionPercentage(),
            'users_worked' => $approvedWorks->groupBy('user_id')->count(),
            'work_days' => $approvedWorks->groupBy('work_date')->count(),
            'pending_approvals' => $task->dailyWorks()->pendingApproval()->count(),
            'status' => $task->status,
        ];
    }

    /**
     * Delete task (only if no daily work exists)
     */
    public function deleteTask(Task $task): bool
    {
        if ($task->dailyWorks()->exists()) {
            throw new \Exception('Cannot delete task with existing work entries.');
        }

        return $task->delete();
    }

    /**
     * Get active tasks
     */
    public function getActiveTasks(): Collection
    {
        return Task::forActiveOrders()
            ->where('status', '!=', 'completed')
            ->with(['order', 'assignedTo'])
            ->get();
    }

    /**
     * Get tasks for specific user
     */
    public function getTasksForUser(int $userId): Collection
    {
        return Task::where('assigned_to', $userId)
            ->with(['order'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Get tasks summary for dashboard
     */
    public function getTasksSummary(array $filters = []): array
    {
        $query = Task::query();

        // Apply filters
        if (!empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (!empty($filters['active_orders_only'])) {
            $query->forActiveOrders();
        }

        $tasks = $query->get();

        return [
            'total_tasks' => $tasks->count(),
            'open_tasks' => $tasks->where('status', 'open')->count(),
            'in_progress_tasks' => $tasks->where('status', 'in_progress')->count(),
            'completed_tasks' => $tasks->where('status', 'completed')->count(),
            'overdue_tasks' => $tasks->filter(function ($task) {
                return $task->end_date && $task->end_date->isPast() && $task->status !== 'completed';
            })->count(),
            'unassigned_tasks' => $tasks->whereNull('assigned_to')->count(),
        ];
    }
}