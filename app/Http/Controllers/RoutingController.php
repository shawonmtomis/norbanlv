<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
class RoutingController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Redirector|RedirectResponse
    {
        if (Auth::user()) {
            return redirect('/dashboards/index');
        } else {
            return redirect('auth1/login');
        }
    }

    /**
     * Display a view based on the first route param
     */
    public function root(Request $request, $first): View
    {
        if (!ViewFacade::exists($first)) {
            abort(404);
        }
        return view($first);
    }

    /**
     * second level route
     */
    public function secondLevel(Request $request, $first, $second): View
    {
        // Special handling for dashboard to include summary statistics
        if ($first === 'dashboards' && $second === 'index') {
            // Get summary data from knit and woven requisitions
            $knitQuery = DB::table('knit_yarn_requisitions as k')->select([
                'k.id', 'k.style', 'k.order_qty', 'k.fob_value', 'k.sample_yarn', 'k.bulk_yarn', 'k.total_req_yarn',
                DB::raw("'knit' as entry_type")
            ]);

            $wovenQuery = DB::table('woven_fabric_requisitions as w')->select([
                'w.id', 'w.style', 'w.order_qty', 'w.fob_value', 'w.sample_yarn', 'w.bulk_yarn', 'w.total_req_yarn',
                DB::raw("'woven' as entry_type")
            ]);

            // Calculate summary totals
            // Clone queries before union to avoid mutating builders used elsewhere
            $totalCalculationQuery = (clone $knitQuery)->unionAll((clone $wovenQuery));
            $totalResults = DB::table(DB::raw("({$totalCalculationQuery->toSql()}) as combined_results"))
                ->mergeBindings($totalCalculationQuery)
                ->get();

            $totalStyles = $totalResults->unique('style')->count();
            $totalOrderQty = $totalResults->sum('order_qty');
            $totalFobValue = $totalResults->sum('fob_value');
            $totalSampleYarn = $totalResults->sum('sample_yarn');
            $totalBulkYarn = $totalResults->sum('bulk_yarn');
            $totalReqYarn = $totalResults->sum('total_req_yarn');

            // Combined No of Style from both tables (sum of no_of_style)
            $totalNoOfStyles = (int) (DB::table('knit_yarn_requisitions')->sum('no_of_style') + DB::table('woven_fabric_requisitions')->sum('no_of_style'));

            // Separate knit and woven totals
            $totalSampleYarnKnit = (float) DB::table('knit_yarn_requisitions')->sum('sample_yarn');
            $totalBulkYarnKnit = (float) DB::table('knit_yarn_requisitions')->sum('bulk_yarn');
            $totalReqYarnKnit = (float) DB::table('knit_yarn_requisitions')->sum('total_req_yarn');
            $totalNoOfStylesKnit = (int) DB::table('knit_yarn_requisitions')->sum('no_of_style');

            $totalSampleYarnWoven = (float) DB::table('woven_fabric_requisitions')->sum('sample_yarn');
            $totalBulkYarnWoven = (float) DB::table('woven_fabric_requisitions')->sum('bulk_yarn');
            $totalReqYarnWoven = (float) DB::table('woven_fabric_requisitions')->sum('total_req_yarn');
            $totalNoOfStylesWoven = (int) DB::table('woven_fabric_requisitions')->sum('no_of_style');

            // Accessories Requisition summary data
            $accessoriesQuery = \App\Models\AccessoriesRequisition::query();
            $accessoriesItems = collect($accessoriesQuery->get());
            $accessoriesTotalStyles = $accessoriesItems->unique('style')->count();
            $accessoriesTotalOrderQty = $accessoriesItems->sum('order_qty');
            $accessoriesTotalOrderQtyWithPercentage = $accessoriesItems->sum('order_qty_with_percentage');
            $accessoriesTotalGarmentFOBPrice = $accessoriesItems->sum('garment_fob_price');
            $accessoriesTotalGarmentValue = $accessoriesItems->sum('total_garment_value');
            $accessoriesTotalCostPerPcs = $accessoriesItems->sum('cost_per_pcs');
            $accessoriesTotalAccValue = $accessoriesItems->sum('acc_value');

            // Asset Management summary data
            $totalAssets = \App\Models\Assets\Asset::count();
            $activeAssignments = \App\Models\AssetAssignment::where('status', 'active')->count();
            $maintenanceDue = \App\Models\MaintenanceTicket::where('status', 'pending')->count();
            $assetValue = \App\Models\Assets\Asset::sum('purchase_cost') ?? 0;

            return view($first . '.' . $second, compact(
                'totalStyles',
                'totalNoOfStyles',
                'totalOrderQty',
                'totalFobValue',
                'totalSampleYarn',
                'totalBulkYarn',
                'totalReqYarn',
                'totalSampleYarnKnit',
                'totalBulkYarnKnit',
                'totalReqYarnKnit',
                'totalNoOfStylesKnit',
                'totalSampleYarnWoven',
                'totalBulkYarnWoven',
                'totalReqYarnWoven',
                'totalNoOfStylesWoven',
                'accessoriesTotalStyles',
                'accessoriesTotalOrderQty',
                'accessoriesTotalOrderQtyWithPercentage',
                'accessoriesTotalGarmentFOBPrice',
                'accessoriesTotalGarmentValue',
                'accessoriesTotalCostPerPcs',
                'accessoriesTotalAccValue',
                'totalAssets',
                'activeAssignments',
                'maintenanceDue',
                'assetValue'
            ));
        }

        return view($first . '.' . $second);
    }

    /**
     * third level route
     */
    public function thirdLevel(Request $request, $first, $second, $third): View
    {
        return view($first . '.' . $second . '.' . $third);
    }
}
