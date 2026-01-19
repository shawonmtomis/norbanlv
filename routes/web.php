<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\RoutingController;

Route::get('/.well-known/{any}', function () {
    abort(404);
})->where('any', '.*');

require __DIR__ . '/auth.php';
require base_path('routes/assets.php');

require __DIR__.'/order_summary.php';
require __DIR__.'/vehicle-management.php';

// Broadcasting authentication routes
Route::post('/broadcasting/auth', function(\Illuminate\Http\Request $request) {
    return Auth::check() ? response()->json(['auth' => Auth::user()->createToken('broadcasting')->plainTextToken ?? 'authenticated']) : response()->json(['error' => 'Unauthorized'], 403);
})->middleware('auth');



Route::group(['prefix' => '/', 'middleware' => ['auth', 'updateLastActivity']], function () {
    Route::get('', [RoutingController::class, 'index'])->name('dashboard');

    // Lock Screen routes
    Route::get('auth1/lock-screen', function() {
        return view('auth.lock-screen');
    })->name('lock-screen');

    Route::post('auth1/lock-screen', function(Illuminate\Http\Request $request) {
        $request->validate(['password' => 'required']);

        if (Hash::check($request->password, Auth::user()->password)) {
            return redirect()->route('dashboard')->with('success', 'Welcome back!');
        }

        return back()->withErrors(['password' => 'The provided password is incorrect.']);
    })->name('lock-screen.unlock');

    // Resource routes for Users, Roles and Permissions under apps/users
    Route::group(['prefix' => 'apps/users'], function () {
        Route::resource('users', App\Http\Controllers\UserController::class);
        Route::resource('roles', App\Http\Controllers\RoleController::class);
        Route::resource('permissions', App\Http\Controllers\PermissionController::class);
    });
    // System modules (Factories, Departments, Designations, Locations, Buyers, Brands, Depts)
    Route::group(['prefix' => 'apps/system', 'as' => 'system.'], function () {
        Route::resource('factories', App\Http\Controllers\System\FactoryController::class);
        Route::resource('locations', App\Http\Controllers\System\LocationController::class);
        Route::resource('departments', App\Http\Controllers\System\DepartmentController::class);
        Route::resource('designations', App\Http\Controllers\System\DesignationController::class);

        // Buyer Management modules
        Route::resource('buyers', App\Http\Controllers\BuyerController::class);
        Route::resource('brands', App\Http\Controllers\BrandController::class);
        Route::resource('depts', App\Http\Controllers\DeptController::class);

        // Class module
        Route::resource('classes', App\Http\Controllers\ClassController::class);

        // Supplier Management
        Route::resource('suppliers', App\Http\Controllers\System\SupplierController::class);
        Route::get('suppliers/{id}/restore', [App\Http\Controllers\System\SupplierController::class, 'restore'])->name('suppliers.restore');
        Route::delete('suppliers/{id}/force-delete', [App\Http\Controllers\System\SupplierController::class, 'forceDelete'])->name('suppliers.force-delete');
        Route::patch('suppliers/{supplier}/rating', [App\Http\Controllers\System\SupplierController::class, 'updateRating'])->name('suppliers.update-rating');
        Route::get('suppliers-api', [App\Http\Controllers\System\SupplierController::class, 'api'])->name('suppliers.api');
        Route::get('suppliers-export', [App\Http\Controllers\System\SupplierController::class, 'export'])->name('suppliers.export');
        Route::get('suppliers-statistics', [App\Http\Controllers\System\SupplierController::class, 'statisticsReport'])->name('suppliers.statistics');

        // Bank Management
        Route::resource('banks', App\Http\Controllers\System\BankController::class);
        Route::get('banks/{id}/restore', [App\Http\Controllers\System\BankController::class, 'restore'])->name('banks.restore');
        Route::delete('banks/{id}/force-delete', [App\Http\Controllers\System\BankController::class, 'forceDelete'])->name('banks.force-delete');
        Route::get('banks-api', [App\Http\Controllers\System\BankController::class, 'api'])->name('banks.api');
        Route::get('banks-export', [App\Http\Controllers\System\BankController::class, 'export'])->name('banks.export');

        // API routes for cascading dropdowns
        Route::get('api/locations/{factory}', [App\Http\Controllers\System\LocationController::class, 'getByFactory'])->name('api.locations.by.factory');
        Route::get('api/departments/{location}', [App\Http\Controllers\System\DepartmentController::class, 'getByLocation'])->name('api.departments.by.location');
        Route::get('api/designations/{department}', [App\Http\Controllers\System\DesignationController::class, 'getByDepartment'])->name('api.designations.by.department');

        // API routes for Buyer cascading dropdowns
        Route::get('api/brands/{buyer}', [App\Http\Controllers\BrandController::class, 'getByBuyer'])->name('api.brands.by.buyer');
        Route::get('api/depts/{brand}', [App\Http\Controllers\DeptController::class, 'getByBrand'])->name('api.depts.by.brand');
    });

    // Style modules (Order Types, Items, Seasons)
    Route::group(['prefix' => 'apps/style', 'as' => 'style.'], function () {
        Route::resource('order-types', App\Http\Controllers\Style\OrderTypeController::class);
        Route::resource('items', App\Http\Controllers\Style\ItemController::class);
        Route::resource('seasons', App\Http\Controllers\Style\SeasonController::class);
    });

    // PO Details modules (Colors)
    Route::group(['prefix' => 'apps/podetails', 'as' => 'podetails.'], function () {
        Route::resource('colors', App\Http\Controllers\PODetails\ColorController::class);
    });

    // Delay Summary modules (Reprint Shipment Modes)
    Route::group(['prefix' => 'apps/delaysummary', 'as' => 'delaysummary.'], function () {
        Route::resource('reprint-shipment-modes', App\Http\Controllers\DelaySummary\ReprintShipmentModeController::class);
    });

    // Shipments modules (Shipment Mode, Shipout Condition, Shipment Status, Payment Rcvc Status)
    Route::group(['prefix' => 'apps/shipments', 'as' => 'shipments.'], function () {
        Route::resource('shipment-modes', App\Http\Controllers\Shipments\ShipmentModeController::class);
        Route::resource('shipout-conditions', App\Http\Controllers\Shipments\ShipoutConditionController::class);
        Route::resource('shipment-statuses', App\Http\Controllers\Shipments\ShipmentStatusController::class);
        Route::resource('payment-rcvc-statuses', App\Http\Controllers\Shipments\PaymentRcvcStatusController::class);
    });

    // Accessories modules (Accessories Item, Accessories Unit, Accessories Name)
    Route::group(['prefix' => 'apps/accessories', 'as' => 'accessories.'], function () {
        Route::resource('accessories-item', App\Http\Controllers\Accessories\AccessoriesItemController::class);
        Route::resource('accessories-unit', App\Http\Controllers\Accessories\AccessoriesUnitController::class);
        Route::resource('accessories-name', App\Http\Controllers\Accessories\AccessoriesNameController::class);
    });

    // Styling Details modules (Embellishment, Zipper, Button, Woven Trim, Import Item, Fabric Type, Part)
    Route::group(['prefix' => 'apps/styling-details', 'as' => 'stylingdetails.'], function () {
        Route::resource('embellishments', App\Http\Controllers\StylingDetails\EmbellishmentController::class);
        Route::resource('zippers', App\Http\Controllers\StylingDetails\ZipperController::class);
        Route::resource('buttons', App\Http\Controllers\StylingDetails\ButtonController::class);
        Route::resource('woven-trims', App\Http\Controllers\StylingDetails\WovenTrimController::class);
        Route::resource('import-items', App\Http\Controllers\StylingDetails\ImportItemController::class);
        Route::resource('fabric-types', App\Http\Controllers\StylingDetails\FabricTypeController::class);
        Route::resource('parts', App\Http\Controllers\StylingDetails\PartController::class);
    });

    // Fabrics modules (AOP, Composition, Dye Type, Fabric Finish Type, Fabric Status, Fabric Type, Sustainability, Wash Info At Garmenting)
    Route::group(['prefix' => 'apps/fabrics', 'as' => 'fabrics.'], function () {
        Route::resource('aops', App\Http\Controllers\Fabrics\AopController::class);
        Route::resource('compositions', App\Http\Controllers\Fabrics\CompositionController::class);
        Route::resource('dye-types', App\Http\Controllers\Fabrics\DyeTypeController::class);
        Route::resource('fabric-finish-types', App\Http\Controllers\Fabrics\FabricFinishTypeController::class);
        Route::resource('fabric-statuses', App\Http\Controllers\Fabrics\FabricStatusController::class);
        Route::resource('fabric-types', App\Http\Controllers\Fabrics\FabricTypeController::class);
        Route::resource('sustainabilities', App\Http\Controllers\Fabrics\SustainabilityController::class);
        Route::resource('wash-info-at-garmentings', App\Http\Controllers\Fabrics\WashInfoAtGarmentingController::class);
    });

    // Price And Purchase modules (Price Status, Short Order Status)
    Route::group(['prefix' => 'apps/price-and-purchase', 'as' => 'priceandpurchase.'], function () {
        Route::resource('price-statuses', App\Http\Controllers\PriceAndPurchase\PriceStatusController::class);
        Route::resource('short-order-statuses', App\Http\Controllers\PriceAndPurchase\ShortOrderStatusController::class);
    });

    // Yarns modules (Yarn Mill Name, Yarn Status, Yarn Count, Yarn Type, Gsm)
    Route::group(['prefix' => 'apps/yarns', 'as' => 'yarns.'], function () {
        Route::resource('yarn-mill-names', App\Http\Controllers\Yarns\YarnMillNameController::class);
        Route::resource('yarn-statuses', App\Http\Controllers\Yarns\YarnStatusController::class);
        Route::resource('yarn-counts', App\Http\Controllers\Yarns\YarnCountController::class);
        Route::resource('yarn-types', App\Http\Controllers\Yarns\YarnTypeController::class);
        Route::resource('gsms', App\Http\Controllers\Yarns\GsmController::class);
    });

    // Trims modules (Trim Status)
    Route::group(['prefix' => 'apps/trims', 'as' => 'trims.'], function () {
        Route::resource('trim-statuses', App\Http\Controllers\Trims\TrimStatusController::class);
    });

    // Sample Status modules (Base Hanger Status, First/Proto Status, Print/Embr. S/Off Status, Black SS/Fit Status, Test Sample Status, GSS/PP Status, FFP Status)
    Route::group(['prefix' => 'apps/sample-status', 'as' => 'samplestatus.'], function () {
        Route::resource('base-hanger-statuses', App\Http\Controllers\SampleStatus\BaseHangerStatusController::class);
        Route::resource('first-proto-statuses', App\Http\Controllers\SampleStatus\FirstProtoStatusController::class);
        Route::resource('print-embr-soff-statuses', App\Http\Controllers\SampleStatus\PrintEmbrSoffStatusController::class);
        Route::resource('black-ss-fit-statuses', App\Http\Controllers\SampleStatus\BlackSsFitStatusController::class);
        Route::resource('test-sample-statuses', App\Http\Controllers\SampleStatus\TestSampleStatusController::class);
        Route::resource('gss-pp-statuses', App\Http\Controllers\SampleStatus\GssPpStatusController::class);
        Route::resource('ffp-statuses', App\Http\Controllers\SampleStatus\FfpStatusController::class);
    });

    // Productions modules (Production File Status, Garment Production Status)
    Route::group(['prefix' => 'apps/productions', 'as' => 'productions.'], function () {
        Route::resource('production-file-statuses', App\Http\Controllers\Productions\ProductionFileStatusController::class);
        Route::resource('garment-production-statuses', App\Http\Controllers\Productions\GarmentProductionStatusController::class);
    });

    // Bulk Hanger modules (Bulk Hanger Status)
    Route::group(['prefix' => 'apps/bulk-hanger', 'as' => 'bulkhanger.'], function () {
        Route::resource('bulk-hanger-statuses', App\Http\Controllers\BulkHanger\BulkHangerStatusController::class);
    });

        // Accessories Requisition module
        Route::group(['prefix' => 'apps/accessories-requisition', 'as' => 'accessoriesrequisition.'], function () {
                Route::match(['post', 'delete'], 'requisitions/bulk', [App\Http\Controllers\AccessoriesRequisitionController::class, 'bulk'])->name('requisitions.bulk');
            Route::resource('requisitions', App\Http\Controllers\AccessoriesRequisitionController::class);
        });

    // Global route alias for Final Budgets (redirect to Knit & Woven finalized pivot list for now)
    Route::get('final-budgets', function() {
        return redirect()->route('requisitions.knit-woven.pivot.finalized.index');
    })->name('final-budgets');

    // Requisitions modules (Knit/Woven Requisitions)
    Route::group(['prefix' => 'apps/requisitions', 'as' => 'requisitions.'], function () {
        // Pivot page for Knit & Woven Requisitions (supports GET filter and POST update)
        Route::match(['get','post'], 'knit-woven/pivot', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivot'])->name('knit-woven.pivot');
        // Dedicated update route for pivot POST updates (keeps pivot() logic for GET rendering)
        Route::post('knit-woven/pivot/update', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotUpdate'])->name('knit-woven.pivot.update');
        Route::get('knit-woven/pivot/print', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotPrint'])->name('knit-woven.pivot.print');
        Route::post('knit-woven/pivot/finalize', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotUpdateFinal'])->name('knit-woven.pivot.updateFinal');
        Route::get('knit-woven/pivot/finalized', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotFinalizedIndex'])->name('knit-woven.pivot.finalized.index');
        Route::get('knit-woven/pivot/finalized/{pivot}', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotFinalizedShow'])->name('knit-woven.pivot.finalized.show')->whereNumber('pivot');
        Route::get('knit-woven/pivot/finalized/{pivot}/print', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotFinalizedPrint'])->name('knit-woven.pivot.finalized.print')->whereNumber('pivot');
        Route::get('knit-woven/pivot/finalized/{pivot}/json', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotFinalizedJson'])->name('knit-woven.pivot.finalized.json')->whereNumber('pivot');
        Route::post('knit-woven/pivot/finalized/{pivot}/approve', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotApprove'])->name('knit-woven.pivot.finalized.approve')->whereNumber('pivot');
        Route::post('knit-woven/pivot/finalized/{pivot}/reject', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotReject'])->name('knit-woven.pivot.finalized.reject')->whereNumber('pivot');
        Route::delete('knit-woven/pivot/finalized/{pivot}', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotFinalizedDelete'])->name('knit-woven.pivot.finalized.delete')->whereNumber('pivot');
        Route::post('knit-woven/pivot/finalized/{pivot}/restore', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotFinalizedRestore'])->name('knit-woven.pivot.finalized.restore')->whereNumber('pivot');
        Route::get('knit-woven/pivot/finalized/trash', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotFinalizedTrash'])->name('knit-woven.pivot.finalized.trash');
        Route::post('knit-woven/pivot/finalized/bulk-restore', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotFinalizedBulkRestore'])->name('knit-woven.pivot.finalized.bulk-restore');
        Route::delete('knit-woven/pivot/finalized/bulk-delete', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'pivotFinalizedBulkDelete'])->name('knit-woven.pivot.finalized.bulk-delete');
        Route::get('knit-woven/print', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'print'])->name('knit-woven.print');
        Route::get('knit-woven/totals', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'getTotals'])->name('knit-woven.totals');
        Route::post('knit-woven/bulk-copy', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'bulkCopy'])->name('knit-woven.bulk-copy');
        Route::post('knit-woven/bulk-update', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'bulkUpdate'])->name('knit-woven.bulk-update');
        Route::delete('knit-woven/bulk-delete', [App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class, 'bulkDelete'])->name('knit-woven.bulk-delete');
        Route::resource('knit-woven', App\Http\Controllers\Requisitions\KnitWovenRequisitionController::class);
    });

    // Import Export Statement Module
    Route::group(['prefix' => 'apps/import-export', 'as' => 'import-export.'], function () {
        // File Management (Root Entity)
        Route::resource('files', App\Http\Controllers\ImportExport\FileController::class);
        Route::get('files/{file}/export', [App\Http\Controllers\ImportExport\FileController::class, 'export'])->name('files.export');

        // Export LC (1:1 with File)
        Route::resource('files.export-lcs', App\Http\Controllers\ImportExport\ExportLcController::class)->except(['index', 'show']);

        // BTB LC (1:N with File)
        Route::resource('files.btb-lcs', App\Http\Controllers\ImportExport\BtbLcController::class)->except(['index', 'show']);

        // Yarn Receipts (1:N with File)
        Route::resource('files.yarn-receipts', App\Http\Controllers\ImportExport\YarnReceiptController::class)->except(['index', 'show']);

        // Export Bills (1:N with File)
        Route::resource('files.export-bills', App\Http\Controllers\ImportExport\ExportBillController::class)->except(['index', 'show']);

        // API endpoints for ERP integration
        Route::prefix('api')->group(function () {
            Route::post('files/sync', [App\Http\Controllers\ImportExport\FileController::class, 'syncFromErp'])->name('api.files.sync');
            Route::post('export-lcs/sync', [App\Http\Controllers\ImportExport\ExportLcController::class, 'syncFromErp'])->name('api.export-lcs.sync');
            Route::post('btb-lcs/sync', [App\Http\Controllers\ImportExport\BtbLcController::class, 'syncFromErp'])->name('api.btb-lcs.sync');
            Route::post('yarn-receipts/sync', [App\Http\Controllers\ImportExport\YarnReceiptController::class, 'syncFromErp'])->name('api.yarn-receipts.sync');
            Route::post('export-bills/sync', [App\Http\Controllers\ImportExport\ExportBillController::class, 'syncFromErp'])->name('api.export-bills.sync');
            Route::get('btb-lc-balance', [App\Http\Controllers\ImportExport\YarnReceiptController::class, 'getBtbLcBalance'])->name('api.btb-lc-balance');
        });
    });

    // Daily Work Module Routes
    Route::prefix('daily-work')->name('daily-work.')->group(function () {
        Route::get('/', [App\Http\Controllers\DailyWorkController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\DailyWorkController::class, 'store'])->name('store');
        Route::get('/{dailyWork}/show', [App\Http\Controllers\DailyWorkController::class, 'show'])->name('show');
        Route::put('/{dailyWork}', [App\Http\Controllers\DailyWorkController::class, 'update'])->name('update');
        Route::delete('/{dailyWork}', [App\Http\Controllers\DailyWorkController::class, 'destroy'])->name('destroy');
        
        // Work Actions
        Route::post('/{dailyWork}/finish', [App\Http\Controllers\DailyWorkController::class, 'finish'])->name('finish');
        Route::post('/{dailyWork}/approve', [App\Http\Controllers\DailyWorkController::class, 'approve'])->name('approve');
        Route::post('/{dailyWork}/reject', [App\Http\Controllers\DailyWorkController::class, 'reject'])->name('reject');
        
        // Team and Approvals
        Route::get('/team/works', [App\Http\Controllers\DailyWorkController::class, 'team'])->name('team');
        Route::get('/approvals/pending', [App\Http\Controllers\DailyWorkController::class, 'approvals'])->name('approvals');
        
        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [App\Http\Controllers\DailyWorkController::class, 'reports'])->name('index');
            Route::get('/daily', [App\Http\Controllers\DailyWorkController::class, 'dailyReport'])->name('daily');
            Route::get('/monthly', [App\Http\Controllers\DailyWorkController::class, 'monthlyReport'])->name('monthly');
            Route::get('/user', [App\Http\Controllers\DailyWorkController::class, 'userReport'])->name('user');
            Route::get('/order', [App\Http\Controllers\DailyWorkController::class, 'orderReport'])->name('order');
        });
    });


    require __DIR__.'/nchat/web.php';


    Route::get('{first}/{second}/{third}', [RoutingController::class, 'thirdLevel'])->name('third');
    Route::get('{first}/{second}', [RoutingController::class, 'secondLevel'])->name('second');
    Route::get('{any}', [RoutingController::class, 'root'])->name('any');
});
