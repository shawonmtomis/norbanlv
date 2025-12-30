<?php

use App\Http\Controllers\Api\ImportExport\ErpSyncController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// Import Export ERP Integration API Routes
Route::prefix('import-export')->name('api.import-export.')->group(function () {
    
    // File sync endpoints
    Route::post('files/sync', [ErpSyncController::class, 'syncFile'])
        ->name('files.sync');
    Route::get('files/{file_no}/status', [ErpSyncController::class, 'getFileStatus'])
        ->name('files.status');
    
    // Export LC sync endpoints
    Route::post('export-lcs/sync', [ErpSyncController::class, 'syncExportLc'])
        ->name('export-lcs.sync');
    
    // BTB LC sync endpoints
    Route::post('btb-lcs/sync', [ErpSyncController::class, 'syncBtbLc'])
        ->name('btb-lcs.sync');
    
    // Yarn Receipt sync endpoints
    Route::post('yarn-receipts/sync', [ErpSyncController::class, 'syncYarnReceipt'])
        ->name('yarn-receipts.sync');
    
    // Export Bill sync endpoints
    Route::post('export-bills/sync', [ErpSyncController::class, 'syncExportBill'])
        ->name('export-bills.sync');
    
    // Bulk sync endpoint
    Route::post('bulk-sync', [ErpSyncController::class, 'bulkSync'])
        ->name('bulk.sync');
});