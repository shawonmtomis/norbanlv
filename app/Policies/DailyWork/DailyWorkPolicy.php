<?php

namespace App\Policies\DailyWork;

use App\Models\DailyWork\DailyWork;
use App\Models\User;

class DailyWorkPolicy
{
    /**
     * Determine if user can view any daily works
     */
    public function viewAny(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->hasRole(['User', 'Supervisor', 'Admin']);
    }

    /**
     * Determine if user can view specific daily work
     */
    public function view(User $user, DailyWork $dailyWork): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Users can only view their own daily works
        if ($user->hasRole('User')) {
            return $user->id === $dailyWork->user_id;
        }

        // Supervisors and Admins can view all daily works
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can create daily works
     */
    public function create(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->hasRole(['User', 'Supervisor', 'Admin']);
    }

    /**
     * Determine if user can update specific daily work
     */
    public function update(User $user, DailyWork $dailyWork): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Cannot update approved or rejected entries
        if (in_array($dailyWork->status, [DailyWork::STATUS_APPROVED, DailyWork::STATUS_REJECTED])) {
            return false;
        }

        // Users can only update their own draft/submitted daily works
        if ($user->hasRole('User')) {
            return $user->id === $dailyWork->user_id && 
                   in_array($dailyWork->status, [DailyWork::STATUS_DRAFT, DailyWork::STATUS_SUBMITTED]);
        }

        // Supervisors and Admins can update any daily work
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can delete specific daily work
     */
    public function delete(User $user, DailyWork $dailyWork): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Cannot delete approved or rejected entries
        if (in_array($dailyWork->status, [DailyWork::STATUS_APPROVED, DailyWork::STATUS_REJECTED])) {
            return false;
        }

        // Users can only delete their own draft/submitted daily works
        if ($user->hasRole('User')) {
            return $user->id === $dailyWork->user_id && 
                   in_array($dailyWork->status, [DailyWork::STATUS_DRAFT, DailyWork::STATUS_SUBMITTED]);
        }

        // Supervisors and Admins can delete any daily work
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can approve/reject daily works
     */
    public function approve(User $user, DailyWork $dailyWork): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Supervisors and Admins can approve/reject
        if (!$user->hasRole(['Supervisor', 'Admin'])) {
            return false;
        }

        // Cannot approve own work
        if ($user->id === $dailyWork->user_id) {
            return false;
        }

        // Can only approve submitted works
        return $dailyWork->status === DailyWork::STATUS_SUBMITTED;
    }

    /**
     * Determine if user can perform bulk operations
     */
    public function bulkApprove(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Supervisors and Admins can do bulk approval
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can export daily work data
     */
    public function export(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Supervisors and Admins can export
        return $user->hasRole(['Supervisor', 'Admin']);
    }
}