<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DailyWork\DailyWorkController;
use App\Http\Controllers\DailyWork\TaskController;
use App\Http\Controllers\DailyWork\PerformanceReviewController;
use App\Http\Controllers\DailyWork\ReportsController;

/*
|--------------------------------------------------------------------------
| Daily Work Module Routes
|--------------------------------------------------------------------------
| This file contains all routes for the Daily Work module.
| All routes are grouped under 'daily-work' prefix and require authentication.
*/

Route::group([
    'prefix' => 'daily-work', 
    'as' => 'daily-work.', 
    'middleware' => ['auth', 'updateLastActivity']
], function () {
    
    // Dashboard Route
    Route::get('/', [DailyWorkController::class, 'dashboard'])->name('dashboard');
    
    // Daily Work Management Routes
    Route::group(['prefix' => 'daily-works', 'as' => 'daily-works.'], function () {
        Route::resource('/', DailyWorkController::class)->parameters(['' => 'dailyWork']);
        
        // Approval Actions
        Route::post('{dailyWork}/approve', [DailyWorkController::class, 'approve'])->name('approve');
        Route::post('{dailyWork}/reject', [DailyWorkController::class, 'reject'])->name('reject');
        
        // Bulk Actions
        Route::post('bulk-approve', [DailyWorkController::class, 'bulkApprove'])->name('bulk-approve');
        Route::post('bulk-reject', [DailyWorkController::class, 'bulkReject'])->name('bulk-reject');
    });
    
    // Task Management Routes
    Route::group(['prefix' => 'tasks', 'as' => 'tasks.'], function () {
        Route::resource('/', TaskController::class)->parameters(['' => 'task']);
        
        // Task Actions
        Route::post('{task}/complete', [TaskController::class, 'complete'])->name('complete');
        Route::post('{task}/assign', [TaskController::class, 'assign'])->name('assign');
        Route::post('{task}/unassign', [TaskController::class, 'unassign'])->name('unassign');
        
        // Task Data APIs
        Route::get('order/{orderId}', [TaskController::class, 'getTasksForOrder'])->name('for-order');
        Route::get('available-for-user', [TaskController::class, 'getAvailableTasksForUser'])->name('available-for-user');
    });
    
    // Performance Review Routes
    Route::resource('performance-reviews', PerformanceReviewController::class);
    Route::post('performance-reviews/generate-auto', [PerformanceReviewController::class, 'generateAutoReview'])->name('performance-reviews.generate-auto');
    Route::get('performance-reviews/metrics/user', [PerformanceReviewController::class, 'getUserMetrics'])->name('performance-reviews.user-metrics');
    Route::get('performance-reviews/trends/performance', [PerformanceReviewController::class, 'getPerformanceTrends'])->name('performance-reviews.trends');
    
    // Reports Routes
    Route::group(['prefix' => 'reports', 'as' => 'reports.'], function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('daily-work', [ReportsController::class, 'dailyWorkReport'])->name('daily-work');
        Route::get('tasks', [ReportsController::class, 'taskReport'])->name('tasks');
        Route::get('performance', [ReportsController::class, 'performanceReport'])->name('performance');
        Route::get('export/daily-work', [ReportsController::class, 'exportDailyWork'])->name('export.daily-work');
    });
    
    // AJAX Routes for data fetching
    Route::group(['prefix' => 'ajax', 'as' => 'ajax.'], function () {
        Route::get('users/summary', [DailyWorkController::class, 'getUsersSummary'])->name('users.summary');
        Route::get('orders/active', function() {
            $orders = \App\Models\OrderMaster::where('status', 'active')
                ->select('id', 'style_number_name as name')
                ->orderBy('style_number_name')
                ->get();
            return response()->json(['orders' => $orders]);
        })->name('orders.active');
    });
});