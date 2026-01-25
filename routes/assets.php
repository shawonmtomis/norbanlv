<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Assets\AssetController;
use App\Http\Controllers\AssetTypeController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\DepreciationController;

/*
|--------------------------------------------------------------------------
| Asset Management Routes
|--------------------------------------------------------------------------
|
| This file defines all routes for the asset management system. Grouped
| under the web and auth middleware, these routes expose resourceful
| endpoints for assets, types, vendors, assignments, maintenance,
| audits, requests and depreciation. Feel free to adjust middleware or
| route names as needed for your application.
*/

Route::middleware(['web','auth'])->group(function () {
    // Assets CRUD
    Route::resource('assets', AssetController::class);
    // Asset types
    Route::resource('asset-types', AssetTypeController::class);
    // Vendors
    Route::resource('vendors', VendorController::class);
    // Assignments: index/create/store and return

    Route::prefix('assign-assets')->name('assets.')->group(function () {
        Route::resource('/assign', AssignmentController::class)->only(['index','create','store']);
    });

    Route::post('assignments/{assignment}/return', [AssignmentController::class, 'returnAsset'])->name('assignments.return');
    // Maintenance tickets
    Route::resource('maintenance', MaintenanceController::class);

    // Maintenance status actions
    Route::patch('maintenance/{maintenance}/mark-in-progress', [MaintenanceController::class, 'markInProgress'])
         ->name('maintenance.mark-in-progress');
    Route::patch('maintenance/{maintenance}/close', [MaintenanceController::class, 'close'])
         ->name('maintenance.close');
    Route::patch('maintenance/{maintenance}/reopen', [MaintenanceController::class, 'reopen'])
         ->name('maintenance.reopen');
    // Audit sessions
    Route::resource('audits', AuditController::class);
    Route::post('audits/{audit}/start', [AuditController::class, 'start'])->name('audits.start');
    Route::post('audits/{audit}/complete', [AuditController::class, 'complete'])->name('audits.complete');
    Route::get('audits/{audit}/report', [AuditController::class, 'report'])->name('audits.report');

    // Audit items
    Route::put('audit-items/{auditItem}', [\App\Http\Controllers\AuditItemController::class, 'update'])->name('audit-items.update');
    // Asset requests
    Route::resource('requests', RequestController::class);
    // Depreciation
    Route::resource('depreciation', DepreciationController::class);
});
