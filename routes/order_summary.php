<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderSummaryController;

// Test route without auth for debugging
Route::get('/order-summary/test-dropdown', [OrderSummaryController::class, 'getDropdownData'])
    ->name('order-summary.test-dropdown');

// Test meta endpoint without auth for debugging
Route::get('/order-summary/test-meta', [OrderSummaryController::class, 'meta'])
    ->name('order-summary.test-meta');

Route::middleware(['web', 'auth', 'updateLastActivity'])->group(function () {

    Route::get('/order-summary', [OrderSummaryController::class, 'index'])
        ->name('order-summary.index');

    Route::get('/order-summary/create', [OrderSummaryController::class, 'create'])
        ->name('order-summary.create');

    Route::get('/order-summary/data', [OrderSummaryController::class, 'data'])
        ->name('order-summary.data');

    Route::get('/order-summary/meta', [OrderSummaryController::class, 'meta'])
        ->name('order-summary.meta');

    Route::get('/order-summary/dropdown-data', [OrderSummaryController::class, 'getDropdownData'])
        ->name('order-summary.dropdown-data');

    Route::post('/order-summary/bulk-save', [OrderSummaryController::class, 'bulkSave'])
        ->name('order-summary.bulk-save');

    Route::post('/order-summary/store-bulk', [OrderSummaryController::class, 'storeBulk'])
        ->name('order-summary.store-bulk');

    Route::post('/order-summary/duplicate/{order}', [OrderSummaryController::class, 'duplicateRow'])
        ->name('order-summary.duplicate');

    Route::post('/order-summary/upload-artwork/{order}', [OrderSummaryController::class, 'uploadArtwork'])
        ->name('order-summary.upload-artwork');

    Route::post('/order-summary/bulk-copy', [OrderSummaryController::class, 'bulkCopy'])
        ->name('order-summary.bulk-copy');

    Route::post('/order-summary/bulk-delete', [OrderSummaryController::class, 'bulkDelete'])
        ->name('order-summary.bulk-delete');
});
