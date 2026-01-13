<?php

namespace App\Policies\DailyWork;

use App\Models\DailyWork\PerformanceReview;
use App\Models\User;

class PerformanceReviewPolicy
{
    /**
     * Determine if user can view any performance reviews
     */
    public function viewAny(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // All authenticated users can view reviews (with role-based filtering in service)
        return true;
    }

    /**
     * Determine if user can view specific performance review
     */
    public function view(User $user, PerformanceReview $performanceReview): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Users can only view their own performance reviews
        if ($user->hasRole('User')) {
            return $user->id === $performanceReview->user_id;
        }

        // Supervisors and Admins can view all performance reviews
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can create performance reviews
     */
    public function create(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Supervisors and Admins can create performance reviews
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can update specific performance review
     */
    public function update(User $user, PerformanceReview $performanceReview): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only the reviewer or Admin can update the review
        if ($user->hasRole('Admin')) {
            return true;
        }

        if ($user->hasRole('Supervisor')) {
            return $user->id === $performanceReview->reviewer_id;
        }

        // Users cannot update performance reviews
        return false;
    }

    /**
     * Determine if user can delete specific performance review
     */
    public function delete(User $user, PerformanceReview $performanceReview): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Admin can delete performance reviews
        if (!$user->hasRole('Admin')) {
            return false;
        }

        // Cannot delete reviews that are finalized (this could be a future feature)
        return true;
    }

    /**
     * Determine if user can generate auto reviews
     */
    public function generateAutoReview(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Supervisors and Admins can generate auto reviews
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can view performance metrics
     */
    public function viewMetrics(User $user, ?int $targetUserId = null): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Users can only view their own metrics
        if ($user->hasRole('User')) {
            return $targetUserId === null || $targetUserId === $user->id;
        }

        // Supervisors and Admins can view any user's metrics
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can view performance trends
     */
    public function viewTrends(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Users can view their own trends
        if ($user->hasRole('User')) {
            return true;
        }

        // Supervisors and Admins can view all trends
        return $user->hasRole(['Supervisor', 'Admin']);
    }

    /**
     * Determine if user can export performance data
     */
    public function export(User $user): bool
    {
        // Super Admin has all permissions
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only Supervisors and Admins can export performance data
        return $user->hasRole(['Supervisor', 'Admin']);
    }
}