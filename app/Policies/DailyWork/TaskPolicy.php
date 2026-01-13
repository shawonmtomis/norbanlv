<?php

namespace App\Policies\DailyWork;

use App\Models\DailyWork\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine if user can view any tasks
     */
    public function viewAny(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // All authenticated users can view tasks (with role-based filtering in service)
        return true;
    }

    /**
     * Determine if user can view specific task
     */
    public function view(User $user, Task $task): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Users can view tasks if they are assigned to them or if task is unassigned
        if ($user->hasRole('User')) {
            return $task->assigned_to === null || $task->assigned_to === $user->id;
        }

        // Supervisors and Admins can view all tasks
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can create tasks
     */
    public function create(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Supervisors and Admins can create tasks
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can update specific task
     */
    public function update(User $user, Task $task): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Users can only update tasks assigned to them and only certain fields
        if ($user->hasRole('User')) {
            return $task->assigned_to === $user->id;
        }

        // Supervisors and Admins can update any task
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can delete specific task
     */
    public function delete(User $user, Task $task): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Supervisors and Admins can delete tasks
        if (!$user->hasRole(['Supervisor', 'Admin'])) {
            return false;
        }

        // Cannot delete tasks that have associated daily works
        return !$task->dailyWorks()->exists();
    }

    /**
     * Determine if user can assign/unassign tasks
     */
    public function assign(User $user, Task $task): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Supervisors and Admins can assign/unassign tasks
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can mark task as completed
     */
    public function complete(User $user, Task $task): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Users can complete tasks assigned to them
        if ($user->hasRole('User')) {
            return $task->assigned_to === $user->id && $task->status !== 'completed';
        }

        // Supervisors and Admins can complete any task
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can view task progress
     */
    public function viewProgress(User $user, Task $task): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Users can view progress of tasks assigned to them
        if ($user->hasRole('User')) {
            return $task->assigned_to === $user->id;
        }

        // Supervisors and Admins can view progress of any task
        return $user->hasRole(['Supervisor', 'Admin']);
    }
}