<?php

namespace App\Services;

use App\Models\DailyWork;
use App\Models\OrderMaster;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DailyWorkService
{
    /**
     * Create a new daily work entry
     */
    public function createWork(array $data): DailyWork
    {
        return DB::transaction(function () use ($data) {
            // Combine work_date and start_time into a datetime
            $workDate = $data['work_date'] ?? now()->toDateString();
            $startTime = $data['start_time'] ?? now()->format('H:i');
            $startDateTime = Carbon::createFromFormat('Y-m-d H:i', $workDate . ' ' . $startTime);
            
            $work = DailyWork::create([
                'user_id' => $data['user_id'],
                'order_id' => $data['order_id'],
                'work_date' => $workDate,
                'description' => $data['description'],
                'start_time' => $startDateTime,
                'status' => 'working'
            ]);

            return $work;
        });
    }

    /**
     * Finish a work entry
     */
    public function finishWork(DailyWork $work): DailyWork
    {
        if (!$work->canBeFinished()) {
            throw new \Exception('This work cannot be finished.');
        }

        return DB::transaction(function () use ($work) {
            $work->update([
                'end_time' => now(),
                'status' => 'completed'
            ]);

            return $work->fresh();
        });
    }

    /**
     * Approve a work entry
     */
    public function approveWork(DailyWork $work, User $approver): DailyWork
    {
        if (!$work->canBeApproved()) {
            throw new \Exception('This work cannot be approved.');
        }

        return DB::transaction(function () use ($work, $approver) {
            $work->update([
                'status' => 'approved',
                'approved_by' => $approver->id,
                'approved_at' => now()
            ]);

            return $work->fresh();
        });
    }

    /**
     * Reject a work entry
     */
    public function rejectWork(DailyWork $work, User $approver): DailyWork
    {
        if (!$work->canBeApproved()) {
            throw new \Exception('This work cannot be rejected.');
        }

        return DB::transaction(function () use ($work, $approver) {
            $work->update([
                'status' => 'rejected',
                'approved_by' => $approver->id,
                'approved_at' => now()
            ]);

            return $work->fresh();
        });
    }

    /**
     * Get user's daily works
     */
    public function getUserWorks(User $user, array $filters = [])
    {
        $query = DailyWork::with(['order', 'approvedBy'])
            ->byUser($user->id)
            ->orderByDesc('work_date')
            ->orderByDesc('start_time');

        if (isset($filters['status'])) {
            $query->byStatus($filters['status']);
        }

        if (isset($filters['order_id'])) {
            $query->where('order_id', $filters['order_id']);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('work_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('work_date', '<=', $filters['date_to']);
        }

        return $query->get();
    }

    /**
     * Get team works for approval
     */
    public function getTeamWorksForApproval(array $filters = [])
    {
        $query = DailyWork::with(['user.department', 'user.designation', 'order', 'approvedBy'])
            ->pendingApproval()
            ->orderByDesc('work_date')
            ->orderByDesc('start_time');

        if (isset($filters['user_id'])) {
            $query->byUser($filters['user_id']);
        }

        if (isset($filters['department_id'])) {
            $query->whereHas('user', function($q) use ($filters) {
                $q->where('department_id', $filters['department_id']);
            });
        }

        if (isset($filters['designation_id'])) {
            $query->whereHas('user', function($q) use ($filters) {
                $q->where('designation_id', $filters['designation_id']);
            });
        }

        if (isset($filters['order_id'])) {
            $query->where('order_id', $filters['order_id']);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('work_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('work_date', '<=', $filters['date_to']);
        }

        return $query->get();
    }

    /**
     * Get all team works
     */
    public function getTeamWorks(array $filters = [])
    {
        $query = DailyWork::with(['user.department', 'user.designation', 'order', 'approvedBy'])
            ->orderByDesc('work_date')
            ->orderByDesc('start_time');

        if (isset($filters['user_id'])) {
            $query->byUser($filters['user_id']);
        }

        if (isset($filters['department_id'])) {
            $query->whereHas('user', function($q) use ($filters) {
                $q->where('department_id', $filters['department_id']);
            });
        }

        if (isset($filters['designation_id'])) {
            $query->whereHas('user', function($q) use ($filters) {
                $q->where('designation_id', $filters['designation_id']);
            });
        }

        if (isset($filters['order_id'])) {
            $query->where('order_id', $filters['order_id']);
        }

        if (isset($filters['status'])) {
            $query->byStatus($filters['status']);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('work_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('work_date', '<=', $filters['date_to']);
        }

        return $query->get();
    }

    /**
     * Get daily report
     */
    public function getDailyReport($date)
    {
        return DailyWork::with(['user.department', 'user.designation', 'order', 'approvedBy'])
            ->whereDate('work_date', $date)
            ->orderBy('user_id')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get monthly report
     */
    public function getMonthlyReport($year, $month)
    {
        return DailyWork::with(['user.department', 'user.designation', 'order', 'approvedBy'])
            ->whereYear('work_date', $year)
            ->whereMonth('work_date', $month)
            ->orderBy('work_date')
            ->orderBy('user_id')
            ->get();
    }

    /**
     * Get user-wise work report
     */
    public function getUserWiseReport($userId, $dateFrom = null, $dateTo = null)
    {
        $query = DailyWork::with(['user.department', 'user.designation', 'order', 'approvedBy'])
            ->byUser($userId)
            ->orderBy('work_date')
            ->orderBy('start_time');

        if ($dateFrom) {
            $query->whereDate('work_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('work_date', '<=', $dateTo);
        }

        return $query->get();
    }

    /**
     * Get order-wise work report
     */
    public function getOrderWiseReport($orderId, $dateFrom = null, $dateTo = null)
    {
        $query = DailyWork::with(['user.department', 'user.designation', 'order', 'approvedBy'])
            ->where('order_id', $orderId)
            ->orderBy('work_date')
            ->orderBy('start_time');

        if ($dateFrom) {
            $query->whereDate('work_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('work_date', '<=', $dateTo);
        }

        return $query->get();
    }

    /**
     * Calculate total working hours for a user in date range
     */
    public function calculateUserTotalHours($userId, $dateFrom, $dateTo)
    {
        $totalMinutes = DailyWork::byUser($userId)
            ->where('status', 'approved')
            ->whereDate('work_date', '>=', $dateFrom)
            ->whereDate('work_date', '<=', $dateTo)
            ->sum('total_minutes');

        return round($totalMinutes / 60, 2);
    }

    /**
     * Calculate total working hours for an order
     */
    public function calculateOrderTotalHours($orderId, $dateFrom = null, $dateTo = null)
    {
        $query = DailyWork::where('order_id', $orderId)
            ->where('status', 'approved');

        if ($dateFrom) {
            $query->whereDate('work_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('work_date', '<=', $dateTo);
        }

        $totalMinutes = $query->sum('total_minutes');

        return round($totalMinutes / 60, 2);
    }
}