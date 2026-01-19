<?php

namespace App\Policies;

use App\Models\User;
use App\Models\DailyWork;

class DailyWorkPolicy
{
    /**
     * Determine whether the user can view any daily works.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('daily-work.view');
    }

    /**
     * Determine whether the user can view the daily work.
     */
    public function view(User $user, DailyWork $dailyWork): bool
    {
        // User can view their own work
        if ($user->id === $dailyWork->user_id) {
            return $user->hasPermission('daily-work.view');
        }

        // Or user can view team work
        return $user->hasPermission('daily-work.view-team');
    }

    /**
     * Determine whether the user can create daily works.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('daily-work.create');
    }

    /**
     * Determine whether the user can create daily works for others.
     */
    public function createForOthers(User $user): bool
    {
        return $user->hasPermission('daily-work.create-for-others');
    }

    /**
     * Determine whether the user can update the daily work.
     */
    public function update(User $user, DailyWork $dailyWork): bool
    {
        // Can't edit approved or rejected work
        if (!$dailyWork->canBeEdited()) {
            return false;
        }

        // User can update their own work
        if ($user->id === $dailyWork->user_id) {
            return $user->hasPermission('daily-work.create');
        }

        // Or user can update team work if has permission
        return $user->hasPermission('daily-work.create-for-others');
    }

    /**
     * Determine whether the user can finish the daily work.
     */
    public function finish(User $user, DailyWork $dailyWork): bool
    {
        // Can only finish working status
        if (!$dailyWork->canBeFinished()) {
            return false;
        }

        // User can finish their own work
        if ($user->id === $dailyWork->user_id) {
            return $user->hasPermission('daily-work.create');
        }

        // Or user can finish team work if has permission
        return $user->hasPermission('daily-work.create-for-others');
    }

    /**
     * Determine whether the user can delete the daily work.
     */
    public function delete(User $user, DailyWork $dailyWork): bool
    {
        // Can't delete approved work
        if ($dailyWork->status === 'approved') {
            return false;
        }

        // User can delete their own work
        if ($user->id === $dailyWork->user_id) {
            return $user->hasPermission('daily-work.create');
        }

        // Or user can delete team work if has permission
        return $user->hasPermission('daily-work.create-for-others');
    }

    /**
     * Determine whether the user can approve daily works.
     */
    public function approve(User $user): bool
    {
        return $user->hasPermission('daily-work.approve');
    }

    /**
     * Determine whether the user can approve specific daily work.
     */
    public function approveWork(User $user, DailyWork $dailyWork): bool
    {
        // Can only approve completed work
        if (!$dailyWork->canBeApproved()) {
            return false;
        }

        // Can't approve own work
        if ($user->id === $dailyWork->user_id) {
            return false;
        }

        return $user->hasPermission('daily-work.approve');
    }

    /**
     * Determine whether the user can view team works.
     */
    public function viewTeam(User $user): bool
    {
        return $user->hasPermission('daily-work.view-team');
    }

    /**
     * Determine whether the user can view reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->hasPermission('daily-work.view-report');
    }
}