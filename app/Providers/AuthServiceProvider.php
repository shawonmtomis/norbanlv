<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Requisitions\KnitYarnRequisition::class => \App\Policies\KnitWovenRequisitionPolicy::class,
        \App\Models\Requisitions\WovenFabricRequisition::class => \App\Policies\KnitWovenRequisitionPolicy::class,
        \App\Models\RequisitionPivot::class => \App\Policies\RequisitionPivotPolicy::class,
        
        // Daily Work Module Policies
        \App\Models\DailyWork\DailyWork::class => \App\Policies\DailyWork\DailyWorkPolicy::class,
        \App\Models\DailyWork\Task::class => \App\Policies\DailyWork\TaskPolicy::class,
        \App\Models\DailyWork\PerformanceReview::class => \App\Policies\DailyWork\PerformanceReviewPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
        parent::boot();
        // Super Admin override: allow all actions for users with 'Super Admin' role
        Gate::before(function ($user, $ability) {
            if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
                return true;
            }
            return null;
        });
    }
}
