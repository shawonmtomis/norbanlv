<?php

namespace App\Policies;

use App\Models\User;
use App\Models\RequisitionPivot;

class RequisitionPivotPolicy
{
    /**
     * Determine whether the user can finalize a pivot snapshot.
     */
    public function finalize(User $user)
    {
        // Allow Super Admins and Admins
        if ($user->hasRole(['Super Admin', 'Admin'])) return true;

        // Allow users with explicit permission
        if ($user->hasPermission('knit-woven-requisitions.finalize')) return true;

        return false;
    }

    /**
     * Determine whether the user can approve a pivot snapshot.
     */
    public function approve(User $user)
    {
        // Admins and Super Admins can approve
        if ($user->hasRole(['Super Admin', 'Admin'])) return true;
        // Users with specific permission can approve
        if ($user->hasPermission('knit-woven-requisitions.approve')) return true;
        return false;
    }

    /**
     * Determine whether the user can delete a pivot snapshot.
     */
    public function delete(User $user, ?RequisitionPivot $pivot = null)
    {
        if ($user->hasRole(['Super Admin', 'Admin'])) return true;
        if ($user->hasPermission('knit-woven-requisitions.delete')) return true;
        return false;
    }

    /**
     * Determine whether the user can restore a pivot snapshot.
     */
    public function restore(User $user, ?RequisitionPivot $pivot = null)
    {
        if ($user->hasRole(['Super Admin', 'Admin'])) return true;
        if ($user->hasPermission('knit-woven-requisitions.delete')) return true; // same permission as delete
        return false;
    }
}
