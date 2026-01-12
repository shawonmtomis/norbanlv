<?php

namespace App\Http\Controllers\Requisitions;

use App\Http\Controllers\Controller;
use App\Models\Requisitions\KnitYarnRequisition;
use App\Models\Requisitions\WovenFabricRequisition;
use App\Models\System\Factory;
use App\Models\Buyer;
use App\Models\Brand;
use App\Models\Style\Season;
use App\Models\Dept;
use App\Models\Style\Item;
use App\Models\Yarns\Gsm;
use App\Models\Fabrics\Composition;
use App\Models\Yarns\YarnCount;
use App\Models\Yarns\YarnType;
use App\Models\StylingDetails\Part;
use App\Models\Style\OrderType;
use App\Models\Fabrics\FabricType;
use App\Models\System\Supplier;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\RequisitionPivot;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KnitWovenRequisitionController extends Controller
{
    // If you want to use middleware, set it in routes/web.php or as a protected property if supported
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Filtering parameters
        $buyerIds = $request->input('buyer_id', []);
        $brandIds = $request->input('brand_id', []);
        $styles = $request->input('style', []);
        $itemIds = $request->input('item_id', []);
        $jobNumbers = $request->input('job_no', []);
        $contractNumbers = $request->input('contract_number', []);
        $entryDateFrom = $request->input('entry_date_from');
        $entryDateTo = $request->input('entry_date_to');
        $deliveryDateFrom = $request->input('delivery_date_from');
        $deliveryDateTo = $request->input('delivery_date_to');
        $orderBookingDateFrom = $request->input('order_booking_date_from');
        $orderBookingDateTo = $request->input('order_booking_date_to');
        $rfiSdDateFrom = $request->input('rfi_sd_date_from');
        $rfiSdDateTo = $request->input('rfi_sd_date_to');
        $yarnBookingDateFrom = $request->input('yarn_booking_date_from');
        $yarnBookingDateTo = $request->input('yarn_booking_date_to');
        
        // Per page options
        $perPageOptions = [10, 25, 50, 100, 200, 500];
        $perPage = $request->input('per_page', 50);
        
        $entryType = $request->input('entry_type', 'all');
        
        // Query builder for Knit requisitions (Eloquent builder)
        $knitQuery = KnitYarnRequisition::with(['factory', 'buyer', 'brand', 'season', 'dept', 'item', 'gsm']);
        
        if (!empty($buyerIds)) {
            $knitQuery->whereIn('buyer_id', (array)$buyerIds);
        }
        if (!empty($brandIds)) {
            $knitQuery->whereIn('brand_id', (array)$brandIds);
        }
        if (!empty($styles)) {
            $knitQuery->whereIn('style', (array)$styles);
        }
        if (!empty($itemIds)) {
            $knitQuery->whereIn('item_id', (array)$itemIds);
        }
        if (!empty($jobNumbers)) {
            $knitQuery->whereIn('job_no', (array)$jobNumbers);
        }
        if (!empty($contractNumbers)) {
            $knitQuery->whereIn('contract_number', (array)$contractNumbers);
        }
        if ($entryDateFrom) {
            $knitQuery->whereDate('created_at', '>=', $entryDateFrom);
        }
        if ($entryDateTo) {
            $knitQuery->whereDate('created_at', '<=', $entryDateTo);
        }
        if ($deliveryDateFrom) {
            $knitQuery->whereDate('delivery_date', '>=', $deliveryDateFrom);
        }
        if ($deliveryDateTo) {
            $knitQuery->whereDate('delivery_date', '<=', $deliveryDateTo);
        }
        if ($orderBookingDateFrom) {
            $knitQuery->whereDate('order_booking_date', '>=', $orderBookingDateFrom);
        }
        if ($orderBookingDateTo) {
            $knitQuery->whereDate('order_booking_date', '<=', $orderBookingDateTo);
        }
        if ($rfiSdDateFrom) {
            $knitQuery->whereDate('po_wise_rfi_sd_date', '>=', $rfiSdDateFrom);
        }
        if ($rfiSdDateTo) {
            $knitQuery->whereDate('po_wise_rfi_sd_date', '<=', $rfiSdDateTo);
        }
        if ($yarnBookingDateFrom) {
            $knitQuery->whereDate('yarn_booking_date', '>=', $yarnBookingDateFrom);
        }
        if ($yarnBookingDateTo) {
            $knitQuery->whereDate('yarn_booking_date', '<=', $yarnBookingDateTo);
        }
        
        // Note: Do not fetch the full lists yet if we can avoid it for performance.
        $knitRequisitions = $knitQuery->orderByDesc('sl')->get()->map(function ($req) {
            $req->entry_type = 'knit';
            return $req;
        });
        
        // Query for Woven requisitions with same filters
        $wovenQuery = WovenFabricRequisition::with(['factory', 'buyer', 'brand', 'season', 'dept', 'item', 'gsm']);
        
        if (!empty($buyerIds)) {
            $wovenQuery->whereIn('buyer_id', (array)$buyerIds);
        }
        if (!empty($brandIds)) {
            $wovenQuery->whereIn('brand_id', (array)$brandIds);
        }
        if (!empty($styles)) {
            $wovenQuery->whereIn('style', (array)$styles);
        }
        if (!empty($itemIds)) {
            $wovenQuery->whereIn('item_id', (array)$itemIds);
        }
        if (!empty($jobNumbers)) {
            $wovenQuery->whereIn('job_no', (array)$jobNumbers);
        }
        if (!empty($contractNumbers)) {
            $wovenQuery->whereIn('contract_number', (array)$contractNumbers);
        }
        if ($entryDateFrom) {
            $wovenQuery->whereDate('created_at', '>=', $entryDateFrom);
        }
        if ($entryDateTo) {
            $wovenQuery->whereDate('created_at', '<=', $entryDateTo);
        }
        if ($deliveryDateFrom) {
            $wovenQuery->whereDate('delivery_date', '>=', $deliveryDateFrom);
        }
        if ($deliveryDateTo) {
            $wovenQuery->whereDate('delivery_date', '<=', $deliveryDateTo);
        }
        if ($orderBookingDateFrom) {
            $wovenQuery->whereDate('order_booking_date', '>=', $orderBookingDateFrom);
        }
        if ($orderBookingDateTo) {
            $wovenQuery->whereDate('order_booking_date', '<=', $orderBookingDateTo);
        }
        if ($rfiSdDateFrom) {
            $wovenQuery->whereDate('po_wise_rfi_sd_date', '>=', $rfiSdDateFrom);
        }
        if ($rfiSdDateTo) {
            $wovenQuery->whereDate('po_wise_rfi_sd_date', '<=', $rfiSdDateTo);
        }
        if ($yarnBookingDateFrom) {
            $wovenQuery->whereDate('yarn_booking_date', '>=', $yarnBookingDateFrom);
        }
        if ($yarnBookingDateTo) {
            $wovenQuery->whereDate('yarn_booking_date', '<=', $yarnBookingDateTo);
        }
        
        $wovenRequisitions = $wovenQuery->orderByDesc('sl')->get()->map(function ($req) {
            $req->entry_type = 'woven';
            return $req;
        });
        
        // Count of each type for display/debug
        $countKnit = $knitRequisitions->count();
        $countWoven = $wovenRequisitions->count();

        // Filter by entry type
        if ($entryType === 'knit') {
            $allRequisitions = $knitRequisitions->sortByDesc('sl');
        } elseif ($entryType === 'woven') {
            $allRequisitions = $wovenRequisitions->sortByDesc('sl');
        } else {
            // Merge and order by creation time (newest first)
            // Sorting by ID across two tables can misplace items because ids are per-table.
            $allRequisitions = $knitRequisitions
                ->merge($wovenRequisitions)
                ->sortByDesc(function ($item) {
                    // Prefer created_at timestamp for ordering; fallback to id if missing
                    // Use timestamp for consistent numeric compare
                    if (isset($item->created_at) && $item->created_at) {
                        try {
                            return is_object($item->created_at) && method_exists($item->created_at, 'timestamp') ? $item->created_at->timestamp : strtotime($item->created_at);
                        } catch (\Exception $e) {
                            return $item->id ?? 0;
                        }
                    }
                    return $item->id ?? 0;
                });
        }
        
        // If entryType is 'all', use DB-level union + pagination to properly page and order
        // across both tables (prevents missing rows due to in-memory sorting and pagination)
        if ($entryType === 'all') {
            // Build minimal union query returning id, entry_type, created_at
            $knitSelect = DB::table('knit_yarn_requisitions as k')
                ->select('k.id', 'k.created_at', DB::raw("'knit' as entry_type"));

            $wovenSelect = DB::table('woven_fabric_requisitions as w')
                ->select('w.id', 'w.created_at', DB::raw("'woven' as entry_type"));

            // Helper: apply same filters to raw query builders
            $this->applyRawFilters($knitSelect, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);
            $this->applyRawFilters($wovenSelect, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);

            $union = $knitSelect->unionAll($wovenSelect);

            // Paginate: build final query from union
            $rawUnionSql = "({$union->toSql()}) as combined";
            $final = DB::table(DB::raw($rawUnionSql))->mergeBindings($union);

            $total = DB::table(DB::raw($rawUnionSql))->mergeBindings($union)->count();

            $page = $request->input('page', 1);
            $offset = ($page - 1) * $perPage;
            $rows = $final->orderBy('created_at', 'desc')->skip($offset)->take($perPage)->get();

            // Transform rows into Eloquent models (respecting order)
            $models = collect();
            foreach ($rows as $r) {
                if ($r->entry_type === 'knit') {
                    $m = KnitYarnRequisition::with(['factory', 'buyer', 'brand', 'season', 'dept', 'item', 'gsm'])->find($r->id);
                } else {
                    $m = WovenFabricRequisition::with(['factory', 'buyer', 'brand', 'season', 'dept', 'item', 'gsm'])->find($r->id);
                }
                if ($m) {
                    $m->entry_type = $r->entry_type;
                    $models->push($m);
                }
            }

            $requisitions = new \Illuminate\Pagination\LengthAwarePaginator(
                $models,
                $total,
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // compute counts of what will be displayed on current page
            $displayKnitOnPage = $requisitions->getCollection()->filter(function ($i) { return isset($i->entry_type) && $i->entry_type === 'knit'; })->count();
            $displayWovenOnPage = $requisitions->getCollection()->filter(function ($i) { return isset($i->entry_type) && $i->entry_type === 'woven'; })->count();
        } else {
            // Manual pagination for single-type views
            $currentPage = $request->input('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $requisitions = new \Illuminate\Pagination\LengthAwarePaginator(
                $allRequisitions->slice($offset, $perPage)->values(),
                $allRequisitions->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        }
        
        // compute counts of displayed rows too (for non-all path)
        $displayKnitOnPage = $requisitions->getCollection()->filter(function ($i) { return isset($i->entry_type) && $i->entry_type === 'knit'; })->count();
        $displayWovenOnPage = $requisitions->getCollection()->filter(function ($i) { return isset($i->entry_type) && $i->entry_type === 'woven'; })->count();

        // Serial numbers by style
        $styleSerials = [];
        $serial = 1;
        $lastStyle = null;
        foreach ($allRequisitions as $req) {
            $currentStyle = $req->style ?? '';
            if ($currentStyle !== $lastStyle) {
                $styleSerials[$currentStyle] = $serial++;
                $lastStyle = $currentStyle;
            }
        }
        
        // Get unique styles and contracts for filters
        $stylesList = KnitYarnRequisition::distinct()->pluck('style')->merge(
            WovenFabricRequisition::distinct()->pluck('style')
        )->filter()->unique()->sort()->values();
        
        $contracts = KnitYarnRequisition::distinct()->pluck('contract_number')->merge(
            WovenFabricRequisition::distinct()->pluck('contract_number')
        )->filter()->unique()->sort()->values();
        
        $jobNumbersList = KnitYarnRequisition::distinct()->pluck('job_no')->merge(
            WovenFabricRequisition::distinct()->pluck('job_no')
        )->filter()->unique()->sort()->values();

        // Get dropdowns for inline editing
        $factories = Factory::where('is_active', true)->orderBy('name')->get();
        $buyers = Buyer::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $seasons = Season::where('is_active', true)->orderBy('name')->get();
        $depts = Dept::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get();
        $gsms = Gsm::where('is_active', true)->orderBy('name')->get();
        $orderTypes = \App\Models\Style\OrderType::where('is_active', true)->orderBy('name')->get();
        $fabricTypes = \App\Models\Fabrics\FabricType::where('is_active', true)->orderBy('name')->get();
        $parts = Part::where('is_active', true)->orderBy('name')->get();
        $yarnTypes = YarnType::where('is_active', true)->orderBy('name')->get();
        $yarnCounts = YarnCount::where('is_active', true)->orderBy('name')->get();
        $compositions = Composition::where('is_active', true)->orderBy('name')->get();

        // Calculate totals for summary cards based on current filters
        // Use raw DB query builders for totals so we don't mutate the Eloquent builders or run into union column mismatch issues
        $knitTotalsQuery = DB::table('knit_yarn_requisitions as k')->select([
            'k.sl', DB::raw("'knit' as type"), 'k.order_type', 'k.item_id as item_id', 'k.season_id as season_id', 'k.style', 'k.job_no', 'k.order_qty', 'k.fob_value', 'k.sample_yarn', 'k.bulk_yarn', 'k.total_req_yarn'
        ]);
        $wovenTotalsQuery = DB::table('woven_fabric_requisitions as w')->select([
            'w.sl', DB::raw("'woven' as type"), 'w.order_type', 'w.item_id as item_id', 'w.season_id as season_id', 'w.style', 'w.job_no', 'w.order_qty', 'w.fob_value', 'w.sample_yarn', 'w.bulk_yarn', 'w.total_req_yarn'
        ]);

        // Apply raw filters to totals queries
        $this->applyRawFilters($knitTotalsQuery, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);
        $this->applyRawFilters($wovenTotalsQuery, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);

        $totalCalculationQuery = (clone $knitTotalsQuery)->unionAll((clone $wovenTotalsQuery));
        $totalResults = DB::table(DB::raw("({$totalCalculationQuery->toSql()}) as combined_results"))
            ->mergeBindings($totalCalculationQuery)
            ->get();

        $totalStyles = $totalResults->unique('style')->count();
        $totalOrderQty = $totalResults->sum('order_qty');
        $totalFobValue = $totalResults->sum('fob_value');
        $totalSampleYarn = $totalResults->sum('sample_yarn');
        $totalBulkYarn = $totalResults->sum('bulk_yarn');
        $totalReqYarn = $totalResults->sum('total_req_yarn');

        // Separate totals by entry type: compute knit (kg) totals and woven (yds) totals using the raw totals queries
        $totalSampleYarnKnit = (float) $knitTotalsQuery->sum('sample_yarn');
        $totalBulkYarnKnit = (float) $knitTotalsQuery->sum('bulk_yarn');
        $totalReqYarnKnit = (float) $knitTotalsQuery->sum('total_req_yarn');

        $totalSampleYarnWoven = (float) $wovenTotalsQuery->sum('sample_yarn');
        $totalBulkYarnWoven = (float) $wovenTotalsQuery->sum('bulk_yarn');
        $totalReqYarnWoven = (float) $wovenTotalsQuery->sum('total_req_yarn');

        return view('apps.requisitions.knit-woven.index', compact(
            'requisitions',
            'factories',
            'buyers',
            'brands',
            'seasons',
            'depts',
            'items',
            'gsms',
            'orderTypes',
            'fabricTypes',
            'parts',
            'yarnTypes',
            'yarnCounts',
            'compositions',
            'stylesList',
            'contracts',
            'jobNumbersList',
            'styleSerials',
            'perPage',
            'perPageOptions',
            'totalStyles',
            'totalOrderQty',
            'totalFobValue',
            'totalSampleYarn',
            'totalBulkYarn',
            'totalReqYarn',
            'totalSampleYarnKnit',
            'totalBulkYarnKnit',
            'totalReqYarnKnit',
            'totalSampleYarnWoven',
            'totalBulkYarnWoven',
            'totalReqYarnWoven',
                'entryType',
            'countKnit',
            'countWoven',
            'displayKnitOnPage',
            'displayWovenOnPage'
        ));
    }

    /**
     * Display the pivot summary for knit and woven requisitions.
     */
    public function pivot(Request $request)
    {
        // Check if selected requisitions are provided (from Create Budget functionality)
        $selectedIds = $request->input('selected_ids');
        $selectedTypes = $request->input('selected_types');
        
        // Initialize arrays for selected IDs by type
        $knitIds = [];
        $wovenIds = [];
        
        // If selected IDs provided, parse and categorize them
        if ($selectedIds && $selectedTypes) {
            $selectedIdArray = explode(',', $selectedIds);
            $selectedTypeArray = explode(',', $selectedTypes);
            
            // Categorize selected IDs by type
            foreach ($selectedIdArray as $index => $id) {
                if (isset($selectedTypeArray[$index])) {
                    if ($selectedTypeArray[$index] === 'knit') {
                        $knitIds[] = $id;
                    } elseif ($selectedTypeArray[$index] === 'woven') {
                        $wovenIds[] = $id;
                    }
                }
            }
        }

        // Basic filter parameters (reuse index filtering shape)
        $buyerIds = $request->input('buyer_id', []);
        $brandIds = $request->input('brand_id', []);
        $styles = $request->input('style', []);
        // Additional filters used by the pivot summary queries
        $itemIds = $request->input('item_id', []);
        $jobNumbers = $request->input('job_no', []);
        $contractNumbers = $request->input('contract_number', []);
        $orderBookingDateFrom = $request->input('order_booking_date_from');
        $orderBookingDateTo = $request->input('order_booking_date_to');
        $rfiSdDateFrom = $request->input('rfi_sd_date_from');
        $rfiSdDateTo = $request->input('rfi_sd_date_to');
        $yarnBookingDateFrom = $request->input('yarn_booking_date_from');
        $yarnBookingDateTo = $request->input('yarn_booking_date_to');
        $entryDateFrom = $request->input('entry_date_from');
        $entryDateTo = $request->input('entry_date_to');
        $deliveryDateFrom = $request->input('delivery_date_from');
        $deliveryDateTo = $request->input('delivery_date_to');

        // Simple dropdowns
        $buyers = Buyer::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        // Replace vendor lookup with supplier list (mills are suppliers)
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();
        // Legacy variable for blades that still reference mills
        $mills = $suppliers;

        // Build knit yarn groups
        $knitGroupQuery = DB::table('knit_yarn_requisitions as k')
            ->select([
                'k.yarn_count', 'k.composition', 'k.fabric_type',
                DB::raw('SUM(k.total_req_yarn) as sum_total_req_yarn'),
                DB::raw('SUM(k.stock_yarn) as use_from_stock'),
                DB::raw('(SUM(k.total_req_yarn) - SUM(k.stock_yarn)) as need_to_purchase'),
            ])->groupBy('k.yarn_count', 'k.composition', 'k.fabric_type');

        // Build woven fabric groups
        $wovenGroupQuery = DB::table('woven_fabric_requisitions as w')
            ->select([
                'w.style', 'w.composition', 'w.fabrication',
                DB::raw('SUM(w.total_req_yarn) as sum_total_req_fabric'),
                DB::raw('SUM(w.stock_yarn) as use_from_stock'),
                DB::raw('(SUM(w.total_req_yarn) - SUM(w.stock_yarn)) as need_to_purchase'),
            ])->groupBy('w.style', 'w.composition', 'w.fabrication');

        // Extract auto-populate filter values from selected requisitions
        $autoPopulatedFilters = [];
        $showResults = true; // Default: show results
        
        // Special handling for load_snapshot parameter
        if ($request->has('load_snapshot')) {
            $showResults = true;
            $snapshotId = $request->get('load_snapshot');
            
            // Load the finalized pivot to get its filters and apply them
            $snapshot = RequisitionPivot::find($snapshotId);
            if ($snapshot && $snapshot->filters) {
                $snapshotFilters = $snapshot->filters;
                
                // Apply the saved filters to current request
                if (isset($snapshotFilters['buyer_id']) && !$request->has('buyer_id')) {
                    $buyerIds = is_array($snapshotFilters['buyer_id']) ? $snapshotFilters['buyer_id'] : [$snapshotFilters['buyer_id']];
                }
                if (isset($snapshotFilters['brand_id']) && !$request->has('brand_id')) {
                    $brandIds = is_array($snapshotFilters['brand_id']) ? $snapshotFilters['brand_id'] : [$snapshotFilters['brand_id']];
                }
                if (isset($snapshotFilters['style']) && !$request->has('style')) {
                    $styles = is_array($snapshotFilters['style']) ? $snapshotFilters['style'] : [$snapshotFilters['style']];
                }
                if (isset($snapshotFilters['entry_date_from']) && !$request->has('entry_date_from')) {
                    $entryDateFrom = $snapshotFilters['entry_date_from'];
                }
                if (isset($snapshotFilters['entry_date_to']) && !$request->has('entry_date_to')) {
                    $entryDateTo = $snapshotFilters['entry_date_to'];
                }
                if (isset($snapshotFilters['delivery_date_from']) && !$request->has('delivery_date_from')) {
                    $deliveryDateFrom = $snapshotFilters['delivery_date_from'];
                }
                if (isset($snapshotFilters['delivery_date_to']) && !$request->has('delivery_date_to')) {
                    $deliveryDateTo = $snapshotFilters['delivery_date_to'];
                }
                
                // Apply selected requisitions from snapshot if available
                if (isset($snapshotFilters['selected_ids']) && isset($snapshotFilters['selected_types'])) {
                    $selectedIds = $snapshotFilters['selected_ids'];
                    $selectedTypes = $snapshotFilters['selected_types'];
                }
            }
        } else
        if ($selectedIds && $selectedTypes) {
            // If coming from Create Budget, don't show results until user clicks Filter
            // EXCEPT when force_show_results is set (when loading finalized data)
            $showResults = $request->has('buyer_id') || $request->has('brand_id') || $request->has('style') || 
                          $request->has('entry_date_from') || $request->has('delivery_date_from') ||
                          $request->has('force_show_results');
            
            if (!$showResults) {
                // Extract unique values from selected requisitions for auto-population
                $selectedIdArray = explode(',', $selectedIds);
                $selectedTypeArray = explode(',', $selectedTypes);
                
                $autoKnitIds = [];
                $autoWovenIds = [];
                foreach ($selectedIdArray as $index => $id) {
                    if (isset($selectedTypeArray[$index])) {
                        if ($selectedTypeArray[$index] === 'knit') {
                            $autoKnitIds[] = $id;
                        } elseif ($selectedTypeArray[$index] === 'woven') {
                            $autoWovenIds[] = $id;
                        }
                    }
                }
                
                // Get filter values from selected knit requisitions
                if (!empty($autoKnitIds)) {
                    $knitFilterData = DB::table('knit_yarn_requisitions as k')
                        ->leftJoin('buyers as b', 'k.buyer_id', '=', 'b.id')
                        ->leftJoin('brands as br', 'k.brand_id', '=', 'br.id')
                        ->leftJoin('items as i', 'k.item_id', '=', 'i.id')
                        ->select('k.buyer_id', 'b.name as buyer_name', 'k.brand_id', 'br.name as brand_name', 
                               'k.style', 'k.item_id', 'i.name as item_name', 'k.job_no', 'k.contract_number')
                        ->whereIn('k.id', $autoKnitIds)
                        ->get();
                    
                    foreach ($knitFilterData as $row) {
                        if ($row->buyer_id && !in_array($row->buyer_id, $autoPopulatedFilters['buyer_ids'] ?? [])) {
                            $autoPopulatedFilters['buyer_ids'][] = $row->buyer_id;
                            $autoPopulatedFilters['buyer_names'][] = $row->buyer_name;
                        }
                        if ($row->brand_id && !in_array($row->brand_id, $autoPopulatedFilters['brand_ids'] ?? [])) {
                            $autoPopulatedFilters['brand_ids'][] = $row->brand_id;
                            $autoPopulatedFilters['brand_names'][] = $row->brand_name;
                        }
                        if ($row->style && !in_array($row->style, $autoPopulatedFilters['styles'] ?? [])) {
                            $autoPopulatedFilters['styles'][] = $row->style;
                        }
                        if ($row->item_id && !in_array($row->item_id, $autoPopulatedFilters['item_ids'] ?? [])) {
                            $autoPopulatedFilters['item_ids'][] = $row->item_id;
                            $autoPopulatedFilters['item_names'][] = $row->item_name;
                        }
                        if ($row->job_no && !in_array($row->job_no, $autoPopulatedFilters['job_numbers'] ?? [])) {
                            $autoPopulatedFilters['job_numbers'][] = $row->job_no;
                        }
                        if ($row->contract_number && !in_array($row->contract_number, $autoPopulatedFilters['contract_numbers'] ?? [])) {
                            $autoPopulatedFilters['contract_numbers'][] = $row->contract_number;
                        }
                    }
                }
                
                // Get filter values from selected woven requisitions
                if (!empty($autoWovenIds)) {
                    $wovenFilterData = DB::table('woven_fabric_requisitions as w')
                        ->leftJoin('buyers as b', 'w.buyer_id', '=', 'b.id')
                        ->leftJoin('brands as br', 'w.brand_id', '=', 'br.id')
                        ->leftJoin('items as i', 'w.item_id', '=', 'i.id')
                        ->select('w.buyer_id', 'b.name as buyer_name', 'w.brand_id', 'br.name as brand_name',
                               'w.style', 'w.item_id', 'i.name as item_name', 'w.job_no', 'w.contract_number')
                        ->whereIn('w.id', $autoWovenIds)
                        ->get();
                    
                    foreach ($wovenFilterData as $row) {
                        if ($row->buyer_id && !in_array($row->buyer_id, $autoPopulatedFilters['buyer_ids'] ?? [])) {
                            $autoPopulatedFilters['buyer_ids'][] = $row->buyer_id;
                            $autoPopulatedFilters['buyer_names'][] = $row->buyer_name;
                        }
                        if ($row->brand_id && !in_array($row->brand_id, $autoPopulatedFilters['brand_ids'] ?? [])) {
                            $autoPopulatedFilters['brand_ids'][] = $row->brand_id;
                            $autoPopulatedFilters['brand_names'][] = $row->brand_name;
                        }
                        if ($row->style && !in_array($row->style, $autoPopulatedFilters['styles'] ?? [])) {
                            $autoPopulatedFilters['styles'][] = $row->style;
                        }
                        if ($row->item_id && !in_array($row->item_id, $autoPopulatedFilters['item_ids'] ?? [])) {
                            $autoPopulatedFilters['item_ids'][] = $row->item_id;
                            $autoPopulatedFilters['item_names'][] = $row->item_name;
                        }
                        if ($row->job_no && !in_array($row->job_no, $autoPopulatedFilters['job_numbers'] ?? [])) {
                            $autoPopulatedFilters['job_numbers'][] = $row->job_no;
                        }
                        if ($row->contract_number && !in_array($row->contract_number, $autoPopulatedFilters['contract_numbers'] ?? [])) {
                            $autoPopulatedFilters['contract_numbers'][] = $row->contract_number;
                        }
                    }
                }
            }
        }

        // Apply filters based on whether specific requisitions are selected
        if ($selectedIds && $selectedTypes) {
            // Filter by specific selected requisitions
            if (!empty($knitIds)) {
                $knitGroupQuery->whereIn('k.id', $knitIds);
            } else {
                // No knit requisitions selected, return empty results
                $knitGroupQuery->whereRaw('1 = 0');
            }
            
            if (!empty($wovenIds)) {
                $wovenGroupQuery->whereIn('w.id', $wovenIds);
            } else {
                // No woven requisitions selected, return empty results
                $wovenGroupQuery->whereRaw('1 = 0');
            }
        } else {
            // Apply regular raw filters when no specific requisitions are selected
            $this->applyRawFilters($knitGroupQuery, $buyerIds, $brandIds, $styles, [], [], [], $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, null, null, null, null, null, null);
            $this->applyRawFilters($wovenGroupQuery, $buyerIds, $brandIds, $styles, [], [], [], $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, null, null, null, null, null, null);
        }

        // Only get results if showResults is true
        if ($showResults) {
            $yarnGroups = $knitGroupQuery->orderByDesc('sum_total_req_yarn')->get();
            $wovenGroups = $wovenGroupQuery->orderByDesc('sum_total_req_fabric')->get();
        } else {
            $yarnGroups = collect([]);
            $wovenGroups = collect([]);
        }

        // Build style summary for accessories totals - apply same filtering logic
        $styleSummaryQuery = DB::table('knit_yarn_requisitions as k')
            ->select('k.style', DB::raw('SUM(k.order_qty) as order_qty'))
            ->groupBy('k.style');
            
        if ($selectedIds && $selectedTypes && !empty($knitIds)) {
            $styleSummaryQuery->whereIn('k.id', $knitIds);
        } elseif (!$selectedIds) {
            $this->applyRawFilters($styleSummaryQuery, $buyerIds, $brandIds, $styles, [], [], [], $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, null, null, null, null, null, null);
        } else {
            // No knit IDs selected, empty results
            $styleSummaryQuery->whereRaw('1 = 0');
        }
        $styleSummary = $styleSummaryQuery->get();

        // Build delivery date summaries for Yarn and Woven using dedicated queries
        // Be robust across databases/schema differences: some tables may not have 'delivery_at' column
        $knitDeliveryExpr = Schema::hasColumn('knit_yarn_requisitions', 'delivery_at') ? 'COALESCE(k.delivery_date, k.delivery_at)' : 'k.delivery_date';
        $wovenDeliveryExpr = Schema::hasColumn('woven_fabric_requisitions', 'delivery_at') ? 'COALESCE(w.delivery_date, w.delivery_at)' : 'w.delivery_date';

        $knitDeliveryQuery = DB::table('knit_yarn_requisitions as k')
            ->select([
                DB::raw($knitDeliveryExpr . ' as delivery_date'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(k.total_req_yarn) as total_yarn'),
            ])->groupBy(DB::raw($knitDeliveryExpr));
        $wovenDeliveryQuery = DB::table('woven_fabric_requisitions as w')
            ->select([
                DB::raw($wovenDeliveryExpr . ' as delivery_date'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(w.total_req_yarn) as total_fabric'),
            ])->groupBy(DB::raw($wovenDeliveryExpr));

        // Apply same filtering logic to delivery queries
        if ($selectedIds && $selectedTypes) {
            if (!empty($knitIds)) {
                $knitDeliveryQuery->whereIn('k.id', $knitIds);
            } else {
                $knitDeliveryQuery->whereRaw('1 = 0');
            }
            if (!empty($wovenIds)) {
                $wovenDeliveryQuery->whereIn('w.id', $wovenIds);
            } else {
                $wovenDeliveryQuery->whereRaw('1 = 0');
            }
        } else {
            $this->applyRawFilters($knitDeliveryQuery, $buyerIds, $brandIds, $styles, [], [], [], $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, null, null, null, null, null, null);
            $this->applyRawFilters($wovenDeliveryQuery, $buyerIds, $brandIds, $styles, [], [], [], $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, null, null, null, null, null, null);
        }

        // Only get delivery data if showResults is true
        if ($showResults) {
            $deliveryYarnRaw = $knitDeliveryQuery->orderBy('delivery_date')->get();
            $deliveryWovenRaw = $wovenDeliveryQuery->orderBy('delivery_date')->get();
        } else {
            $deliveryYarnRaw = collect([]);
            $deliveryWovenRaw = collect([]);
        }

        // Build associative arrays keyed by a normalized date string for the view
        $deliveryYarn = [];
        foreach ($deliveryYarnRaw as $r) {
            $d = $r->delivery_date ?? null;
            $key = $d ? (is_string($d) ? date('Y-m-d', strtotime($d)) : (method_exists($d, 'format') ? $d->format('Y-m-d') : (string) $d)) : 'N/A';
            $deliveryYarn[$key] = [
                'order_count' => (int) ($r->order_count ?? 0),
                'total_yarn' => (float) ($r->total_yarn ?? 0),
            ];
        }
        $deliveryWoven = [];
        foreach ($deliveryWovenRaw as $r) {
            $d = $r->delivery_date ?? null;
            $key = $d ? (is_string($d) ? date('Y-m-d', strtotime($d)) : (method_exists($d, 'format') ? $d->format('Y-m-d') : (string) $d)) : 'N/A';
            $deliveryWoven[$key] = [
                'order_count' => (int) ($r->order_count ?? 0),
                'total_fabric' => (float) ($r->total_fabric ?? 0),
            ];
        }

        // Ensure factories are loaded for header labels and filter name resolution
        $factories = Factory::where('is_active', true)->orderBy('name')->get();

        // Compute totals
        $totals = [
            'yarn_total_req' => $yarnGroups->sum('sum_total_req_yarn'),
            'yarn_use_from_stock' => $yarnGroups->sum('use_from_stock'),
            'yarn_need_to_purchase' => $yarnGroups->sum('need_to_purchase'),
            'yarn_cost' => 0,
            'woven_total_req' => $wovenGroups->sum('sum_total_req_fabric'),
            'woven_use_from_stock' => $wovenGroups->sum('use_from_stock'),
            'woven_need_to_purchase' => $wovenGroups->sum('need_to_purchase'),
            'woven_cost' => 0,
        ];

        // If the request contains posted price/stock/need arrays (coming from pivotUpdate or client form),
        // compute yarn/woven costs server-side so that a returned view (via pivotUpdate) contains the
        // recalculated totals instead of relying solely on client-side JS.
        try {
            $yarnSupplierPrices = $request->input('yarn_supplier_prices', $request->input('yarn_vendor_prices', []));
            $yarnManualPrices = $request->input('yarn_price', []);
            $yarnStockPosted = $request->input('yarn_stock', []);
            $yarnNeedPosted = $request->input('yarn_need', []);
            $yarnCost = 0;
            foreach ($yarnGroups as $index => $yg) {
                $stock = (float) ($yarnStockPosted[$index] ?? $yg->use_from_stock);
                $need  = (float) ($yarnNeedPosted[$index] ?? $yg->need_to_purchase);
                $unitPrice = null;
                if (!empty($yarnManualPrices[$index])) {
                    $unitPrice = (float) $yarnManualPrices[$index];
                } else {
                    $minPrice = null;
                    if (isset($yarnSupplierPrices[$index]) && is_array($yarnSupplierPrices[$index])) {
                        foreach ($yarnSupplierPrices[$index] as $v) {
                            if (isset($v['price']) && $v['price'] !== '') {
                                $p = (float) $v['price'];
                                if ($minPrice === null || $p < $minPrice) $minPrice = $p;
                            }
                        }
                    }
                    $unitPrice = $minPrice ?: 0;
                }
                $yarnCost += ($stock + $need) * $unitPrice;
            }
            $wovenSupplierPrices = $request->input('woven_supplier_prices', $request->input('woven_vendor_prices', []));
            $wovenManualPrices = $request->input('woven_price', []);
            $wovenStockPosted = $request->input('woven_stock', []);
            $wovenNeedPosted = $request->input('woven_need', []);
            $wovenCost = 0;
            foreach ($wovenGroups as $index => $wg) {
                $stock = (float) ($wovenStockPosted[$index] ?? $wg->use_from_stock);
                $need = (float) ($wovenNeedPosted[$index] ?? $wg->need_to_purchase);
                $unitPrice = null;
                if (!empty($wovenManualPrices[$index])) {
                    $unitPrice = (float) $wovenManualPrices[$index];
                } else {
                    $minPrice = null;
                    if (isset($wovenSupplierPrices[$index]) && is_array($wovenSupplierPrices[$index])) {
                        foreach ($wovenSupplierPrices[$index] as $v) {
                            if (isset($v['price']) && $v['price'] !== '') {
                                $p = (float) $v['price'];
                                if ($minPrice === null || $p < $minPrice) $minPrice = $p;
                            }
                        }
                    }
                    $unitPrice = $minPrice ?: 0;
                }
                $wovenCost += ($stock + $need) * $unitPrice;
            }
            // Update totals so that the rendered view shows the recalculated values
            $totals['yarn_cost'] = (float) $yarnCost;
            $totals['woven_cost'] = (float) $wovenCost;
            $totalFabricCost = ($totals['yarn_cost'] ?? 0) + ($totals['woven_cost'] ?? 0);
        } catch (\Throwable $e) {
            // If anything goes wrong (missing request arrays), leave defaults
        }

        $percent = [
            'yarn' => 0, 'woven' => 0, 'knit' => 0, 'dye' => 0, 'acc' => 0, 'emb' => 0, 'fabric_total' => 0, 'sub_total' => 0, 'others' => 0
        ];

        // Compute fabric totals for the view; percentage against FOB will be calculated later
        $totalFabricCost = ($totals['yarn_cost'] ?? 0) + ($totals['woven_cost'] ?? 0);

        // Try to prefill supplier headers from the most recent finalized pivot for these filters
        $yarnSupplierHeaders = [];
        $wovenSupplierHeaders = [];
        // Find recent pivots irrespective of filter for now (users can pick appropriate pivot)
        $lastPivot = RequisitionPivot::orderByDesc('finalized_at')->first();
        if ($lastPivot) {
            $rows = $lastPivot->rows ?? [];
            if (isset($rows['yarn']) && is_array($rows['yarn'])) {
                // Extract headers from the first row's supplier_prices if available
                foreach ($rows['yarn'] as $r) {
                    if (!empty($r['supplier_prices']) && is_array($r['supplier_prices'])) {
                        // convert supplier_prices entries to header mapping by index
                        foreach ($r['supplier_prices'] as $idx => $sp) {
                            $yarnSupplierHeaders[$idx] = $sp['supplier_id'] ?? ($sp['mill_id'] ?? null);
                        }
                        break;
                    }
                }
            }
            if (isset($rows['woven']) && is_array($rows['woven'])) {
                foreach ($rows['woven'] as $r) {
                    if (!empty($r['supplier_prices']) && is_array($r['supplier_prices'])) {
                        foreach ($r['supplier_prices'] as $idx => $sp) {
                            $wovenSupplierHeaders[$idx] = $sp['supplier_id'] ?? ($sp['mill_id'] ?? null);
                        }
                        break;
                    }
                }
            }
        }

        // Also fetch a small list of recent finalized pivots for the UI dropdown
        $recentPivots = RequisitionPivot::orderByDesc('finalized_at')->take(20)->get(['id', 'name', 'finalized_at']);

        // Styles and contracts lists for filters
        $stylesList = KnitYarnRequisition::distinct()->pluck('style')->merge(
            WovenFabricRequisition::distinct()->pluck('style')
        )->filter()->unique()->sort()->values();
        $contracts = KnitYarnRequisition::distinct()->pluck('contract_number')->merge(
            WovenFabricRequisition::distinct()->pluck('contract_number')
        )->filter()->unique()->sort()->values();

        // Job number list (for filter/print options) - consolidated from both tables
        $jobNumbersList = KnitYarnRequisition::distinct()->pluck('job_no')->merge(
            WovenFabricRequisition::distinct()->pluck('job_no')
        )->filter()->unique()->sort()->values();

        // Minimal itemNames map for summary table
        $itemNames = Item::orderBy('name')->get()->keyBy('id');
        // Load departments for mapping dept_id -> name
        $depts = Dept::where('is_active', true)->orderBy('name')->get();
        $deptMap = $depts->pluck('name', 'id');

        // Filters & header labels
        $styleFilter = $styles; // selected styles from request
        $filterApplied = (!empty($buyerIds) || !empty($brandIds) || !empty($styles) || $entryDateFrom || $entryDateTo || $deliveryDateFrom || $deliveryDateTo || ($selectedIds && $selectedTypes) || $request->has('load_snapshot'));
        // Build header strings safely when filters are arrays
        $headerBuyerName = $buyers->whereIn('id', (array)$buyerIds)->pluck('name')->implode(', ');
        $factoryIds = (array) $request->input('factory_id', []);
        $factoryName = $factories->whereIn('id', $factoryIds)->pluck('name')->implode(', ');
        $contractNumbersArray = (array) $request->input('contract_number', []);
        $contractNoHeader = implode(', ', $contractNumbersArray);
        $deliveryDateHeader = $deliveryDateTo ?: '';

        // Build basic summaries used by the pivot page
        // Item summary: number of styles and order quantities per item
        $itemSummaryQuery = DB::table('knit_yarn_requisitions as k')
            ->select('k.item_id', 'k.order_type', 'k.dept_id', DB::raw('COUNT(DISTINCT k.style) as count_styles'), DB::raw('SUM(k.order_qty) as sum_order_qty'))
            ->groupBy('k.item_id', 'k.order_type', 'k.dept_id');
        $this->applyRawFilters($itemSummaryQuery, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);
        $itemSummary = $itemSummaryQuery->get()->map(function($r) use ($deptMap) {
            $r->department = $deptMap[$r->dept_id] ?? '';
            return $r;
        });
        $itemTotals = ['count_styles' => $itemSummary->sum('count_styles'), 'sum_order_qty' => $itemSummary->sum('sum_order_qty')];

        // Fabrication-wise yarn summary (fabric_type and gsm)
        $fabricSummaryYarnQuery = DB::table('knit_yarn_requisitions as k')
            ->select('k.fabric_type', 'k.gsm_id', DB::raw('SUM(k.total_req_yarn) as qty_kg'), DB::raw('SUM(k.order_qty) as total_order_qty'))
            ->groupBy('k.fabric_type', 'k.gsm_id');
        $this->applyRawFilters($fabricSummaryYarnQuery, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);
        $fabricSummaryYarn = $fabricSummaryYarnQuery->get();
        // Map gsm_id to gsm_name if present
        if ($fabricSummaryYarn->count()) {
            $gsmIds = $fabricSummaryYarn->pluck('gsm_id')->filter()->unique()->values()->all();
            $gsms = \App\Models\Yarns\Gsm::whereIn('id', $gsmIds)->get()->keyBy('id');
            $fabricSummaryYarn = $fabricSummaryYarn->map(function($r) use($gsms){ $r->gsm_name = $gsms[$r->gsm_id]->name ?? ''; return $r; });
        }

        // Delivery-date-wise yarn summary
        $deliverySummaryYarnQuery = DB::table('knit_yarn_requisitions as k')
            ->select('k.delivery_date', DB::raw('COUNT(DISTINCT k.style) as count_styles'), DB::raw('SUM(k.order_qty) as sum_order_qty'), DB::raw('SUM(k.fob_value) as sum_fob_value'), DB::raw('SUM(k.total_req_yarn) as sum_total_req_yarn'))
            ->groupBy('k.delivery_date');
        $this->applyRawFilters($deliverySummaryYarnQuery, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);
        $deliverySummaryYarn = $deliverySummaryYarnQuery->orderBy('k.delivery_date')->get();

        // Fabrication-wise woven summary
        $fabricSummaryWovenQuery = DB::table('woven_fabric_requisitions as w')
            ->select('w.fabrication', 'w.gsm_id', DB::raw('SUM(w.total_req_yarn) as qty_yds'), DB::raw('SUM(w.order_qty) as total_order_qty'))
            ->groupBy('w.fabrication', 'w.gsm_id');
        $this->applyRawFilters($fabricSummaryWovenQuery, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);
        $fabricSummaryWoven = $fabricSummaryWovenQuery->get();
        if ($fabricSummaryWoven->count()) {
            $gsmIdsW = $fabricSummaryWoven->pluck('gsm_id')->filter()->unique()->values()->all();
            $gsmsW = \App\Models\Yarns\Gsm::whereIn('id', $gsmIdsW)->get()->keyBy('id');
            $fabricSummaryWoven = $fabricSummaryWoven->map(function($r) use($gsmsW){
                $r->gsm_name = $gsmsW[$r->gsm_id]->name ?? '';
                // Keep an explicit fabrication_name for compatibility with views
                $r->fabrication_name = $r->fabrication ?? '';
                return $r;
            });
        }

        // Delivery-date-wise woven summary
        $deliverySummaryWovenQuery = DB::table('woven_fabric_requisitions as w')
            ->select('w.delivery_date', DB::raw('COUNT(DISTINCT w.style) as count_styles'), DB::raw('SUM(w.order_qty) as sum_order_qty'), DB::raw('SUM(w.fob_value) as sum_fob_value'), DB::raw('SUM(w.total_req_yarn) as sum_total_req_yarn'))
            ->groupBy('w.delivery_date');
        $this->applyRawFilters($deliverySummaryWovenQuery, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);
        $deliverySummaryWoven = $deliverySummaryWovenQuery->orderBy('w.delivery_date')->get();

        // Style summary for accessories/embellishment calculation (group by style)
        $styleSummaryQuery = DB::table('knit_yarn_requisitions as k')
            ->select('k.style', DB::raw('SUM(k.order_qty) as order_qty'))
            ->groupBy('k.style');
        $this->applyRawFilters($styleSummaryQuery, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);
        $styleSummary = $styleSummaryQuery->get();

        // Cost rows & override arrays (placeholders for UI inputs and print)
        $knitCostRows = [];
        $dyeCostRows = [];
        $trimCostRows = [];
        $embCostRows = [];

        // Calculate default max vendor/supplier columns to show in the pivot (use existing headers or default to zero)
        // Default is 0 — only show vendor/supplier columns if there are existing headers from a finalized pivot
        $maxVendorCount = max(
            count($yarnSupplierHeaders ?? []),
            count($wovenSupplierHeaders ?? []),
            0
        );

        // Build filter array used by the view (and the finalize endpoint)
        $filters = [
            'buyer_id' => $buyerIds,
            'brand_id' => $brandIds,
            'style' => $styles,
            'entry_date_from' => $entryDateFrom,
            'entry_date_to' => $entryDateTo,
            'delivery_date_from' => $deliveryDateFrom,
            'delivery_date_to' => $deliveryDateTo,
            'contract_number' => $request->input('contract_number'),
            'factory_id' => $request->input('factory_id'),
        ];

        // Compute overall FOB value for the current filters
        $knitFobQuery = DB::table('knit_yarn_requisitions as k')->select(DB::raw('SUM(k.fob_value) as total_fob'));
        $wovenFobQuery = DB::table('woven_fabric_requisitions as w')->select(DB::raw('SUM(w.fob_value) as total_fob'));
        $this->applyRawFilters($knitFobQuery, $buyerIds, $brandIds, $styles, [], [], (array)$filters['contract_number'], $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, null, null, null, null, null, null);
        $this->applyRawFilters($wovenFobQuery, $buyerIds, $brandIds, $styles, [], [], (array)$filters['contract_number'], $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, null, null, null, null, null, null);
        $knitFob = (float) ($knitFobQuery->first()->total_fob ?? 0);
        $wovenFob = (float) ($wovenFobQuery->first()->total_fob ?? 0);
        $overallTotals = ['total_fob' => $knitFob + $wovenFob];

        // Now that overallTotals is computed, calculate fabric percentage of FOB
        $percent['fabric_total'] = ($overallTotals['total_fob'] ?? 0) ? (($totalFabricCost / $overallTotals['total_fob']) * 100) : 0;

        // Some view variables (defaults/overrides) to avoid undefined notices
        $others = 0;
        $overrideKnit = null; $overrideDye = null; $overrideAcc = null; $overrideEmb = null;
        // Dollar rate used in knit/dye conversions; allow users to override via input
        $dollarRate = $request->input('dollar_rate', null);

        // Compute accessory/embellishment sub-total and percentage against total FOB
        // Use overrides if provided; otherwise default to 0 so the blade has a value
        $accCost = (float) ($overrideAcc ?? 0);
        $embCost = (float) ($overrideEmb ?? 0);
        $subTotal = $accCost + $embCost;
        $percent['sub_total'] = ($overallTotals['total_fob'] ?? 0) ? (($subTotal / $overallTotals['total_fob']) * 100) : 0;
        $others = ($overallTotals['total_fob'] ?? 0) ? max(0, ($overallTotals['total_fob'] - $totalFabricCost - $subTotal)) : 0;
        $percent['others'] = ($overallTotals['total_fob'] ?? 0) ? (($others / $overallTotals['total_fob']) * 100) : 0;

        // Calculate selected requisitions information for view
        $selectedRequisitionsInfo = null;
        if ($selectedIds && $selectedTypes) {
            $selectedIdArray = explode(',', $selectedIds);
            $selectedTypeArray = explode(',', $selectedTypes);
            $selectedRequisitionsInfo = [
                'total_selected' => count($selectedIdArray),
                'knit_count' => count(array_filter($selectedTypeArray, fn($type) => $type === 'knit')),
                'woven_count' => count(array_filter($selectedTypeArray, fn($type) => $type === 'woven')),
                'ids' => $selectedIds,
                'types' => $selectedTypes
            ];
        }

        // Provide structures to the blade
        return view('apps.requisitions.knit-woven.pivot', compact(
            'buyers', 'brands', 'suppliers', 'mills', 'yarnGroups', 'wovenGroups', 'totals', 'percent', 'yarnSupplierHeaders', 'wovenSupplierHeaders', 'recentPivots',
            'stylesList', 'contracts', 'jobNumbersList', 'itemNames', 'filterApplied', 'styleFilter', 'headerBuyerName', 'factoryName', 'contractNoHeader', 'deliveryDateHeader', 'itemSummary', 'itemTotals', 'maxVendorCount',
            'filters', 'overallTotals', 'others', 'overrideKnit', 'overrideDye', 'overrideAcc', 'overrideEmb', 'totalFabricCost', 'subTotal', 'dollarRate',
            'fabricSummaryYarn', 'deliverySummaryYarn', 'fabricSummaryWoven', 'deliverySummaryWoven', 'styleSummary', 'knitCostRows', 'dyeCostRows', 'trimCostRows', 'embCostRows', 'deliveryYarn', 'deliveryWoven',
            'selectedRequisitionsInfo', 'autoPopulatedFilters', 'showResults'
        ));
    }

    /**
     * Handle pivot POST update (simple stub for now). Recalculate server-side values to be safe.
     */
    public function pivotUpdate(Request $request)
    {
        // Check if selected requisitions are provided (from Create Budget functionality)
        $selectedIds = $request->input('selected_ids');
        $selectedTypes = $request->input('selected_types');
        
        // Initialize arrays for selected IDs by type
        $knitIds = [];
        $wovenIds = [];
        
        // If selected IDs provided, parse and categorize them
        if ($selectedIds && $selectedTypes) {
            $selectedIdArray = explode(',', $selectedIds);
            $selectedTypeArray = explode(',', $selectedTypes);
            
            // Categorize selected IDs by type
            foreach ($selectedIdArray as $index => $id) {
                if (isset($selectedTypeArray[$index])) {
                    if ($selectedTypeArray[$index] === 'knit') {
                        $knitIds[] = $id;
                    } elseif ($selectedTypeArray[$index] === 'woven') {
                        $wovenIds[] = $id;
                    }
                }
            }
        }

        // Basic validation – accept the posted stock/need/price arrays
        $request->validate([
            'yarn_stock' => 'array',
            'yarn_need' => 'array',
            'woven_stock' => 'array',
            'woven_need' => 'array',
        ]);

        // Accept additional arrays used in client-side UI for non-final updates
        $request->validate([
            'knit_cost_bdt' => 'array',
            'dye_cost_bdt' => 'array',
            'trims_cost_dz' => 'array',
            'emb_cost_dz' => 'array',
            'dollar_rate' => 'nullable|numeric',
            'accessories_currency' => 'nullable|string',
        ]);

        // Recompute server-side groups (copy of pivot/finalize logic) so pending snapshot matches displayed data
        $filters = [
            'buyer_id' => $request->input('buyer_id', []),
            'brand_id' => $request->input('brand_id', []),
            'style' => $request->input('style', []),
            'entry_date_from' => $request->input('entry_date_from'),
            'entry_date_to' => $request->input('entry_date_to'),
            'delivery_date_from' => $request->input('delivery_date_from'),
            'delivery_date_to' => $request->input('delivery_date_to'),
        ];

        // Build knit groups
        $knitGroupQuery = DB::table('knit_yarn_requisitions as k')
            ->select([
                'k.yarn_count', 'k.composition', 'k.fabric_type',
                DB::raw('SUM(k.total_req_yarn) as sum_total_req_yarn'),
                DB::raw('SUM(k.stock_yarn) as use_from_stock'),
                DB::raw('(SUM(k.total_req_yarn) - SUM(k.stock_yarn)) as need_to_purchase'),
            ])->groupBy('k.yarn_count', 'k.composition', 'k.fabric_type');
            
        // Build woven groups
        $wovenGroupQuery = DB::table('woven_fabric_requisitions as w')
            ->select([
                'w.style', 'w.composition', 'w.fabrication',
                DB::raw('SUM(w.total_req_yarn) as sum_total_req_fabric'),
                DB::raw('SUM(w.stock_yarn) as use_from_stock'),
                DB::raw('(SUM(w.total_req_yarn) - SUM(w.stock_yarn)) as need_to_purchase'),
            ])->groupBy('w.style', 'w.composition', 'w.fabrication');
            
        // Apply filters based on whether specific requisitions are selected
        if ($selectedIds && $selectedTypes) {
            // Filter by specific selected requisitions
            if (!empty($knitIds)) {
                $knitGroupQuery->whereIn('k.id', $knitIds);
            } else {
                $knitGroupQuery->whereRaw('1 = 0');
            }
            
            if (!empty($wovenIds)) {
                $wovenGroupQuery->whereIn('w.id', $wovenIds);
            } else {
                $wovenGroupQuery->whereRaw('1 = 0');
            }
        } else {
            // Apply regular raw filters when no specific requisitions are selected
            $this->applyRawFilters($knitGroupQuery, $filters['buyer_id'], $filters['brand_id'], $filters['style'], [], [], [], $filters['entry_date_from'], $filters['entry_date_to'], $filters['delivery_date_from'], $filters['delivery_date_to'], null, null, null, null, null, null);
            $this->applyRawFilters($wovenGroupQuery, $filters['buyer_id'], $filters['brand_id'], $filters['style'], [], [], [], $filters['entry_date_from'], $filters['entry_date_to'], $filters['delivery_date_from'], $filters['delivery_date_to'], null, null, null, null, null, null);
        }
        
        $yarnGroups = $knitGroupQuery->orderByDesc('sum_total_req_yarn')->get();
        $wovenGroups = $wovenGroupQuery->orderByDesc('sum_total_req_fabric')->get();

        // Recompute rows and totals using posted values
        $yarnSupplierPrices = $request->input('yarn_supplier_prices', $request->input('yarn_vendor_prices', []));
        $yarnManualPrices = $request->input('yarn_price', []);
        $yarnStockPosted = $request->input('yarn_stock', []);
        $yarnNeedPosted = $request->input('yarn_need', []);
        $yarnRows = [];
        $yarnCost = 0;
        foreach ($yarnGroups as $index => $yg) {
            $stock = (float) ($yarnStockPosted[$index] ?? $yg->use_from_stock);
            $need  = (float) ($yarnNeedPosted[$index] ?? $yg->need_to_purchase);
            $unitPrice = null;
            if (!empty($yarnManualPrices[$index])) {
                $unitPrice = (float) $yarnManualPrices[$index];
            } else {
                $minPrice = null;
                if (isset($yarnSupplierPrices[$index]) && is_array($yarnSupplierPrices[$index])) {
                    foreach ($yarnSupplierPrices[$index] as $v) {
                        if (isset($v['price']) && $v['price'] !== '') {
                            $p = (float) $v['price'];
                            if ($minPrice === null || $p < $minPrice) $minPrice = $p;
                        }
                    }
                }
                $unitPrice = $minPrice ?: 0;
            }
            $rowValue = ($stock + $need) * $unitPrice;
            $yarnCost += $rowValue;
            $yarnRows[] = [
                'yarn_count' => $yg->yarn_count,
                'composition' => $yg->composition,
                'fabric_type' => $yg->fabric_type,
                'total_req' => (float) $yg->sum_total_req_yarn,
                'use_from_stock' => $stock,
                'need_to_purchase' => $need,
                'unit_price' => $unitPrice,
                'row_value' => $rowValue,
                'supplier_prices' => $yarnSupplierPrices[$index] ?? [],
                'headers' => $request->input('yarn_supplier_headers', []),
            ];
        }

        $wovenSupplierPrices = $request->input('woven_supplier_prices', $request->input('woven_vendor_prices', []));
        $wovenManualPrices = $request->input('woven_price', []);
        $wovenStockPosted = $request->input('woven_stock', []);
        $wovenNeedPosted = $request->input('woven_need', []);
        $wovenRows = [];
        $wovenCost = 0;
        foreach ($wovenGroups as $index => $wg) {
            $stock = (float) ($wovenStockPosted[$index] ?? $wg->use_from_stock);
            $need = (float) ($wovenNeedPosted[$index] ?? $wg->need_to_purchase);
            $unitPrice = null;
            if (!empty($wovenManualPrices[$index])) {
                $unitPrice = (float) $wovenManualPrices[$index];
            } else {
                $minPrice = null;
                if (isset($wovenSupplierPrices[$index]) && is_array($wovenSupplierPrices[$index])) {
                    foreach ($wovenSupplierPrices[$index] as $v) {
                        if (isset($v['price']) && $v['price'] !== '') {
                            $p = (float) $v['price'];
                            if ($minPrice === null || $p < $minPrice) $minPrice = $p;
                        }
                    }
                }
                $unitPrice = $minPrice ?: 0;
            }
            $rowValue = ($stock + $need) * $unitPrice;
            $wovenCost += $rowValue;
            $wovenRows[] = [
                'style' => $wg->style,
                'composition' => $wg->composition,
                'fabrication' => $wg->fabrication,
                'total_req' => (float) $wg->sum_total_req_fabric,
                'use_from_stock' => $stock,
                'need_to_purchase' => $need,
                'unit_price' => $unitPrice,
                'row_value' => $rowValue,
                'supplier_prices' => $wovenSupplierPrices[$index] ?? [],
                'headers' => $request->input('woven_supplier_headers', []),
            ];
        }

        $totals = [
            'yarn_total_req' => (float) $yarnGroups->sum('sum_total_req_yarn'),
            'yarn_use_from_stock' => (float) $yarnGroups->sum('use_from_stock'),
            'yarn_need_to_purchase' => (float) $yarnGroups->sum('need_to_purchase'),
            'yarn_cost' => (float) $yarnCost,
            'woven_total_req' => (float) $wovenGroups->sum('sum_total_req_fabric'),
            'woven_use_from_stock' => (float) $wovenGroups->sum('use_from_stock'),
            'woven_need_to_purchase' => (float) $wovenGroups->sum('need_to_purchase'),
            'woven_cost' => (float) $wovenCost,
        ];

        $overrides = [
            'knit_cost_override' => (float) $request->input('knit_cost_override', 0),
            'dye_cost_override' => (float) $request->input('dye_cost_override', 0),
            'acc_cost_override' => (float) $request->input('acc_cost_override', 0),
            'emb_cost_override' => (float) $request->input('emb_cost_override', 0),
        ];

        $knitCostRows = $request->input('knit_cost_bdt', []);
        $dyeCostRows = $request->input('dye_cost_bdt', []);
        $trimCostRows = $request->input('trims_cost_dz', []);
        $embCostRows = $request->input('emb_cost_dz', []);
        $accessoriesCurrency = $request->input('accessories_currency', 'USD');
        $dollarRateProvided = (float) $request->input('dollar_rate', 0);

        // Build style summary used by accessories totals for this pending snapshot
        $styleSummaryQuery = DB::table('knit_yarn_requisitions as k')
            ->select('k.style', DB::raw('SUM(k.order_qty) as order_qty'))
            ->groupBy('k.style');
            
        if ($selectedIds && $selectedTypes && !empty($knitIds)) {
            $styleSummaryQuery->whereIn('k.id', $knitIds);
        } elseif (!$selectedIds) {
            $this->applyRawFilters($styleSummaryQuery, $filters['buyer_id'] ?? [], $filters['brand_id'] ?? [], $filters['style'] ?? [], [], [], [], $filters['entry_date_from'] ?? null, $filters['entry_date_to'] ?? null, $filters['delivery_date_from'] ?? null, $filters['delivery_date_to'] ?? null, null, null, null, null, null, null);
        } else {
            $styleSummaryQuery->whereRaw('1 = 0');
        }
        $styleSummary = $styleSummaryQuery->get();

        // Compute extra totals (knit/dye/acc/emb) based on posted rows
        $knitUsdTotal = 0; $dyeUsdTotal = 0;
        foreach ($yarnGroups as $i => $yg) {
            $qtyKg = (float) ($yg->sum_total_req_yarn ?? 0);
            $kBdt = isset($knitCostRows[$i]) ? (float) $knitCostRows[$i] : 0;
            $dBdt = isset($dyeCostRows[$i]) ? (float) $dyeCostRows[$i] : 0;
            if ($dollarRateProvided > 0) {
                $knitUsdTotal += ($qtyKg * $kBdt) / $dollarRateProvided;
                $dyeUsdTotal  += ($qtyKg * $dBdt) / $dollarRateProvided;
            }
        }
        $accUsdTotal = 0; $embUsdTotal = 0;
        foreach ($styleSummary ?? [] as $i => $s) {
            $qty = (int) ($s->order_qty ?? 0);
            $qtyDz = $qty / 12.0;
            $tDz = isset($trimCostRows[$i]) ? (float) $trimCostRows[$i] : 0;
            $eDz = isset($embCostRows[$i]) ? (float) $embCostRows[$i] : 0;
            if ($accessoriesCurrency === 'BDT' && $dollarRateProvided > 0) {
                $accUsdTotal += ($qtyDz * $tDz) / $dollarRateProvided;
                $embUsdTotal += ($qtyDz * $eDz) / $dollarRateProvided;
            } else {
                $accUsdTotal += ($qtyDz * $tDz);
                $embUsdTotal += ($qtyDz * $eDz);
            }
        }

        // placeholder othersCalc removed - we compute 'others' later based on totals and components
        // prefer DB total_fob if available (from filter used) otherwise compute fallback
        $knitFobQuery = DB::table('knit_yarn_requisitions as k')->select(DB::raw('SUM(k.fob_value) as total_fob'));
        $wovenFobQuery = DB::table('woven_fabric_requisitions as w')->select(DB::raw('SUM(w.fob_value) as total_fob'));
        $this->applyRawFilters($knitFobQuery, $filters['buyer_id'], $filters['brand_id'], $filters['style'], [], [], (array)$request->input('contract_number', []), $filters['entry_date_from'], $filters['entry_date_to'], $filters['delivery_date_from'], $filters['delivery_date_to'], null, null, null, null, null, null);
        $this->applyRawFilters($wovenFobQuery, $filters['buyer_id'], $filters['brand_id'], $filters['style'], [], [], (array)$request->input('contract_number', []), $filters['entry_date_from'], $filters['entry_date_to'], $filters['delivery_date_from'], $filters['delivery_date_to'], null, null, null, null, null, null);
        $knitFob = (float) ($knitFobQuery->first()->total_fob ?? 0);
        $wovenFob = (float) ($wovenFobQuery->first()->total_fob ?? 0);
        $computedTotalFob = $knitFob + $wovenFob;
        if ((float)$computedTotalFob <= 0) {
            $computedTotalFob = ($totals['yarn_cost'] ?? 0) + ($totals['woven_cost'] ?? 0) + $knitUsdTotal + $dyeUsdTotal + $accUsdTotal + $embUsdTotal;
        }
        $pendingTotals = array_merge($totals, [
            'overrides' => $overrides,
            'knit_cost_rows' => $knitCostRows,
            'dye_cost_rows' => $dyeCostRows,
            'trim_cost_rows' => $trimCostRows,
            'emb_cost_rows' => $embCostRows,
            'dollar_rate' => $dollarRateProvided,
            'accessories_currency' => $accessoriesCurrency,
            'style_summary' => array_map(function($s){ return ['style' => is_array($s) ? ($s['style'] ?? '') : ($s->style ?? ''), 'order_qty' => (int)(is_array($s) ? ($s['order_qty'] ?? 0) : ($s->order_qty ?? 0))]; }, $styleSummary->toArray() ?? []),
            'knit_total' => $knitUsdTotal,
            'dye_total' => $dyeUsdTotal,
            'accessories_total' => $accUsdTotal,
            'embellishment_total' => $embUsdTotal,
            'total_fob' => $computedTotalFob,
            'others' => max(0, ($computedTotalFob - (($totals['yarn_cost'] ?? 0) + ($totals['woven_cost'] ?? 0) + $knitUsdTotal + $dyeUsdTotal + $accUsdTotal + $embUsdTotal)))
        ]);

        $pendingName = $request->input('name') ?? 'Pre-Budget';
        $pendingData = [
            'name' => $pendingName,
            'user_id' => Auth::id(),
            'filters' => $filters,
            'rows' => ['yarn' => $yarnRows, 'woven' => $wovenRows],
            'totals' => $pendingTotals,
            'status' => 'pending',
            'parent_id' => $request->input('source_pivot_id', null),
        ];
        if (Schema::hasColumn('requisition_pivots', 'supplier_headers')) {
            $pendingData['supplier_headers'] = [
                'yarn' => $request->input('yarn_supplier_headers', $request->input('yarn_vendor_headers', [])),
                'woven' => $request->input('woven_supplier_headers', $request->input('woven_vendor_headers', []))
            ];
        }
        $pendingPivot = RequisitionPivot::create($pendingData);

        // Return pivot view with the same posted payload (prices/stock/need) so callers receive the recomputed
        // totals in the rendered HTML. Previously we only merged filters, which hid the posted overrides.
        $payloadKeys = ['yarn_price','yarn_stock','yarn_need','yarn_supplier_prices','yarn_supplier_headers','woven_price','woven_stock','woven_need','woven_supplier_prices','woven_supplier_headers','knit_cost_bdt','dye_cost_bdt','trims_cost_dz','emb_cost_dz','dollar_rate','accessories_currency'];
        $merged = array_merge($filters, $request->only($payloadKeys));
        return $this->pivot($request->merge($merged));
    }

    public function pivotPrint(Request $request)
    {
        // For now reuse pivot view with printable context (client-side prints will format)
        $response = $this->pivot($request);
        // If a specific print view is needed, return that; for now return pivot itself.
        return $response;
    }

    public function pivotUpdateFinal(Request $request)
    {
        // Authorization: ensure user has permission to finalize pivot
        $this->authorize('finalize', \App\Models\RequisitionPivot::class);
        // Validate incoming fields; we'll accept vendor prices as arrays and optional name
        $request->validate([
            'yarn_supplier_headers' => 'array',
            'yarn_supplier_prices' => 'array',
            'yarn_supplier_prices.*' => 'array',
            'yarn_price' => 'array',
            'yarn_stock' => 'array',
            'yarn_need'  => 'array',
            'woven_supplier_headers' => 'array',
            'woven_supplier_prices' => 'array',
            'woven_supplier_prices.*' => 'array',
            'woven_price' => 'array',
            'woven_stock' => 'array',
            'woven_need'  => 'array',
            'name' => 'nullable|string|max:255'
        ]);

        // Recompute server-side groups (like pivot()) to ensure consistent ordering
        $filters = [
            'buyer_id' => $request->input('buyer_id', []),
            'brand_id' => $request->input('brand_id', []),
            'style' => $request->input('style', []),
            'entry_date_from' => $request->input('entry_date_from'),
            'entry_date_to' => $request->input('entry_date_to'),
            'delivery_date_from' => $request->input('delivery_date_from'),
            'delivery_date_to' => $request->input('delivery_date_to'),
            'selected_ids' => $request->input('selected_ids'),
            'selected_types' => $request->input('selected_types'),
        ];

        // Build knit groups (same as pivot)
        $knitGroupQuery = DB::table('knit_yarn_requisitions as k')
            ->select([
                'k.yarn_count', 'k.composition', 'k.fabric_type',
                DB::raw('SUM(k.total_req_yarn) as sum_total_req_yarn'),
                DB::raw('SUM(k.stock_yarn) as use_from_stock'),
                DB::raw('(SUM(k.total_req_yarn) - SUM(k.stock_yarn)) as need_to_purchase'),
            ])->groupBy('k.yarn_count', 'k.composition', 'k.fabric_type');

        // Handle selected requisitions filtering for finalize
        $selectedIds = $filters['selected_ids'];
        $selectedTypes = $filters['selected_types'];
        
        if ($selectedIds && $selectedTypes) {
            $selectedIdArray = is_string($selectedIds) ? explode(',', $selectedIds) : (array)$selectedIds;
            $selectedTypeArray = is_string($selectedTypes) ? explode(',', $selectedTypes) : (array)$selectedTypes;
            
            $knitIds = [];
            $wovenIds = [];
            foreach ($selectedIdArray as $index => $id) {
                if (isset($selectedTypeArray[$index])) {
                    if ($selectedTypeArray[$index] === 'knit') {
                        $knitIds[] = $id;
                    } elseif ($selectedTypeArray[$index] === 'woven') {
                        $wovenIds[] = $id;
                    }
                }
            }
            
            if (!empty($knitIds)) {
                $knitGroupQuery->whereIn('k.id', $knitIds);
            } else {
                $knitGroupQuery->whereRaw('1 = 0');
            }
        } else {
            $this->applyRawFilters($knitGroupQuery, $filters['buyer_id'], $filters['brand_id'], $filters['style'], [], [], [], $filters['entry_date_from'], $filters['entry_date_to'], $filters['delivery_date_from'], $filters['delivery_date_to'], null, null, null, null, null, null);
        }

        $yarnGroups = $knitGroupQuery->orderByDesc('sum_total_req_yarn')->get();

        // Woven groups
        $wovenGroupQuery = DB::table('woven_fabric_requisitions as w')
            ->select([
                'w.style', 'w.composition', 'w.fabrication',
                DB::raw('SUM(w.total_req_yarn) as sum_total_req_fabric'),
                DB::raw('SUM(w.stock_yarn) as use_from_stock'),
                DB::raw('(SUM(w.total_req_yarn) - SUM(w.stock_yarn)) as need_to_purchase'),
            ])->groupBy('w.style', 'w.composition', 'w.fabrication');

        if ($selectedIds && $selectedTypes) {
            if (!empty($wovenIds)) {
                $wovenGroupQuery->whereIn('w.id', $wovenIds);
            } else {
                $wovenGroupQuery->whereRaw('1 = 0');
            }
        } else {
            $this->applyRawFilters($wovenGroupQuery, $filters['buyer_id'], $filters['brand_id'], $filters['style'], [], [], [], $filters['entry_date_from'], $filters['entry_date_to'], $filters['delivery_date_from'], $filters['delivery_date_to'], null, null, null, null, null, null);
        }
        $wovenGroups = $wovenGroupQuery->orderByDesc('sum_total_req_fabric')->get();

        // Recompute totals using posted prices (but recomputed quantities server-side)
        // Accept both 'yarn_supplier_prices' and legacy 'yarn_vendor_prices' naming
        $yarnSupplierPrices = $request->input('yarn_supplier_prices', $request->input('yarn_vendor_prices', []));
        $yarnManualPrices = $request->input('yarn_price', []);
        $yarnStockPosted = $request->input('yarn_stock', []);
        $yarnNeedPosted = $request->input('yarn_need', []);

        $yarnRows = [];
        $yarnCost = 0;
        foreach ($yarnGroups as $index => $yg) {
            $stock = (float) ($yarnStockPosted[$index] ?? $yg->use_from_stock);
            $need  = (float) ($yarnNeedPosted[$index] ?? $yg->need_to_purchase);
            $unitPrice = null;
            if (!empty($yarnManualPrices[$index])) {
                $unitPrice = (float) $yarnManualPrices[$index];
            } else {
                // Find minimum vendor price if provided
                $minPrice = null;
                    if (isset($yarnSupplierPrices[$index]) && is_array($yarnSupplierPrices[$index])) {
                        foreach ($yarnSupplierPrices[$index] as $v) {
                        if (isset($v['price']) && $v['price'] !== '') {
                            $p = (float) $v['price'];
                            if ($minPrice === null || $p < $minPrice) $minPrice = $p;
                        }
                    }
                }
                $unitPrice = $minPrice ?: 0;
            }

            $rowValue = ($stock + $need) * $unitPrice;
            $yarnCost += $rowValue;
            $yarnRows[] = [
                'yarn_count' => $yg->yarn_count,
                'composition' => $yg->composition,
                'fabric_type' => $yg->fabric_type,
                'total_req' => (float) $yg->sum_total_req_yarn,
                'use_from_stock' => $stock,
                'need_to_purchase' => $need,
                'unit_price' => $unitPrice,
                'row_value' => $rowValue,
                'supplier_prices' => $yarnSupplierPrices[$index] ?? [],
                'headers' => $request->input('yarn_supplier_headers', [])
            ];
        }

        // Woven
        $wovenSupplierPrices = $request->input('woven_supplier_prices', $request->input('woven_vendor_prices', []));
        $wovenManualPrices = $request->input('woven_price', []);
        $wovenStockPosted = $request->input('woven_stock', []);
        $wovenNeedPosted = $request->input('woven_need', []);

        $wovenRows = [];
        $wovenCost = 0;
        foreach ($wovenGroups as $index => $wg) {
            $stock = (float) ($wovenStockPosted[$index] ?? $wg->use_from_stock);
            $need = (float) ($wovenNeedPosted[$index] ?? $wg->need_to_purchase);
            $unitPrice = null;
            if (!empty($wovenManualPrices[$index])) {
                $unitPrice = (float) $wovenManualPrices[$index];
            } else {
                $minPrice = null;
                if (isset($wovenSupplierPrices[$index]) && is_array($wovenSupplierPrices[$index])) {
                    foreach ($wovenSupplierPrices[$index] as $v) {
                        if (isset($v['price']) && $v['price'] !== '') {
                            $p = (float) $v['price'];
                            if ($minPrice === null || $p < $minPrice) $minPrice = $p;
                        }
                    }
                }
                $unitPrice = $minPrice ?: 0;
            }
            $rowValue = ($stock + $need) * $unitPrice;
            $wovenCost += $rowValue;
            $wovenRows[] = [
                'style' => $wg->style,
                'composition' => $wg->composition,
                'fabrication' => $wg->fabrication,
                'total_req' => (float) $wg->sum_total_req_fabric,
                'use_from_stock' => $stock,
                'need_to_purchase' => $need,
                'unit_price' => $unitPrice,
                'row_value' => $rowValue,
                'supplier_prices' => $wovenSupplierPrices[$index] ?? [],
                'headers' => $request->input('woven_supplier_headers', [])
            ];
        }

        // Compose totals and compute extra percentages and uses similar to pivot view
        $totals = [
            'yarn_total_req' => (float) $yarnGroups->sum('sum_total_req_yarn'),
            'yarn_use_from_stock' => (float) $yarnGroups->sum('use_from_stock'),
            'yarn_need_to_purchase' => (float) $yarnGroups->sum('need_to_purchase'),
            'yarn_cost' => (float) $yarnCost,
            'woven_total_req' => (float) $wovenGroups->sum('sum_total_req_fabric'),
            'woven_use_from_stock' => (float) $wovenGroups->sum('use_from_stock'),
            'woven_need_to_purchase' => (float) $wovenGroups->sum('need_to_purchase'),
            'woven_cost' => (float) $wovenCost,
        ];

        // Capture cost overrides if provided
        $overrides = [
            'knit_cost_override' => (float) $request->input('knit_cost_override', 0),
            'dye_cost_override' => (float) $request->input('dye_cost_override', 0),
            'acc_cost_override' => (float) $request->input('acc_cost_override', 0),
            'emb_cost_override' => (float) $request->input('emb_cost_override', 0),
        ];

        // Compute TABULAR totals similar to pivotUpdate to keep finalized snapshot consistent
        $dollarRateProvided = (float) $request->input('dollar_rate', 0);
        $accessoriesCurrency = $request->input('accessories_currency', 'USD');
        // Compute knit/dye USD totals if provided via knit_cost_bdt & dye_cost_bdt
        $knitCostRows = $request->input('knit_cost_bdt', []);
        $dyeCostRows = $request->input('dye_cost_bdt', []);
        $trimCostRows = $request->input('trims_cost_dz', []);
        $embCostRows = $request->input('emb_cost_dz', []);
        $styleSummaryQuery = DB::table('knit_yarn_requisitions as k')
            ->select('k.style', DB::raw('SUM(k.order_qty) as order_qty'))
            ->groupBy('k.style');
        $this->applyRawFilters($styleSummaryQuery, $filters['buyer_id'] ?? [], $filters['brand_id'] ?? [], $filters['style'] ?? [], [], [], [], $filters['entry_date_from'] ?? null, $filters['entry_date_to'] ?? null, $filters['delivery_date_from'] ?? null, $filters['delivery_date_to'] ?? null, null, null, null, null, null, null);
        $styleSummary = $styleSummaryQuery->get();

        $knitUsdTotal = 0; $dyeUsdTotal = 0;
        $fabricSummaryYarn = [];
        foreach ($yarnGroups as $i => $yg) {
            $qtyKg = (float) ($yg->sum_total_req_yarn ?? 0);
            $kBdt = isset($knitCostRows[$i]) ? (float) $knitCostRows[$i] : 0;
            $dBdt = isset($dyeCostRows[$i]) ? (float) $dyeCostRows[$i] : 0;
            if ($dollarRateProvided > 0) {
                $knitUsdTotal += ($qtyKg * $kBdt) / $dollarRateProvided;
                $dyeUsdTotal  += ($qtyKg * $dBdt) / $dollarRateProvided;
            }
            $fabricSummaryYarn[] = ['fabric_type' => $yg->fabric_type ?? '', 'fabrication' => $yg->fabric_type ?? '', 'qty_kg' => $qtyKg];
        }

        $accUsdTotal = 0; $embUsdTotal = 0;
        foreach ($styleSummary ?? [] as $i => $s) {
            $qty = (int) ($s->order_qty ?? 0);
            $qtyDz = $qty / 12.0;
            $tDz = isset($trimCostRows[$i]) ? (float) $trimCostRows[$i] : 0;
            $eDz = isset($embCostRows[$i]) ? (float) $embCostRows[$i] : 0;
            if ($accessoriesCurrency === 'BDT' && $dollarRateProvided > 0) {
                $accUsdTotal += ($qtyDz * $tDz) / $dollarRateProvided;
                $embUsdTotal += ($qtyDz * $eDz) / $dollarRateProvided;
            } else {
                $accUsdTotal += ($qtyDz * $tDz);
                $embUsdTotal += ($qtyDz * $eDz);
            }
        }

        // Compute computedTotalFob using DB totals if available otherwise compute fallback
        $knitFobQuery = DB::table('knit_yarn_requisitions as k')->select(DB::raw('SUM(k.fob_value) as total_fob'));
        $wovenFobQuery = DB::table('woven_fabric_requisitions as w')->select(DB::raw('SUM(w.fob_value) as total_fob'));
        $this->applyRawFilters($knitFobQuery, $filters['buyer_id'], $filters['brand_id'], $filters['style'], [], [], (array)$request->input('contract_number', []), $filters['entry_date_from'], $filters['entry_date_to'], $filters['delivery_date_from'], $filters['delivery_date_to'], null, null, null, null, null, null);
        $this->applyRawFilters($wovenFobQuery, $filters['buyer_id'], $filters['brand_id'], $filters['style'], [], [], (array)$request->input('contract_number', []), $filters['entry_date_from'], $filters['entry_date_to'], $filters['delivery_date_from'], $filters['delivery_date_to'], null, null, null, null, null, null);
        $knitFobVal = (float) ($knitFobQuery->first()->total_fob ?? 0);
        $wovenFobVal = (float) ($wovenFobQuery->first()->total_fob ?? 0);
        $computedTotalFob = $knitFobVal + $wovenFobVal;
        if ((float)$computedTotalFob <= 0) {
            $computedTotalFob = ($totals['yarn_cost'] ?? 0) + ($totals['woven_cost'] ?? 0) + $knitUsdTotal + $dyeUsdTotal + $accUsdTotal + $embUsdTotal;
        }
        $finalTotals = array_merge($totals, [
            'overrides' => $overrides,
            'knit_cost_rows' => $knitCostRows,
            'dye_cost_rows' => $dyeCostRows,
            'trim_cost_rows' => $trimCostRows,
            'emb_cost_rows' => $embCostRows,
            'dollar_rate' => $dollarRateProvided,
            'accessories_currency' => $accessoriesCurrency,
            'style_summary' => array_map(function($s){ return ['style' => is_array($s) ? ($s['style'] ?? '') : ($s->style ?? ''), 'order_qty' => (int)(is_array($s) ? ($s['order_qty'] ?? 0) : ($s->order_qty ?? 0))]; }, $styleSummary->toArray() ?? []),
            'knit_total' => $knitUsdTotal,
            'dye_total' => $dyeUsdTotal,
            'accessories_total' => $accUsdTotal,
            'embellishment_total' => $embUsdTotal,
            'total_fob' => $computedTotalFob,
            'others' => max(0, ($computedTotalFob - (($totals['yarn_cost'] ?? 0) + ($totals['woven_cost'] ?? 0) + $knitUsdTotal + $dyeUsdTotal + $accUsdTotal + $embUsdTotal)))
        ]);

        $finalName = $request->input('name');
        if (!$finalName) {
            $firstBuyerId = is_array($filters['buyer_id'] ?? []) && count($filters['buyer_id']) ? $filters['buyer_id'][0] : ($filters['buyer_id'] ?? null);
            $buyerName = null;
            if ($firstBuyerId) {
                $buyer = Buyer::find($firstBuyerId); if ($buyer) $buyerName = $buyer->name;
            }
            $finalName = 'Pre-Budget' . ($buyerName ? ('-' . $buyerName) : '') . '-' . now()->format('j/n/Y');
        }
        $finalizedPivot = RequisitionPivot::create([
            'name' => $finalName,
            'user_id' => Auth::id(),
            'filters' => $filters,
            'rows' => ['yarn' => $yarnRows, 'woven' => $wovenRows],
            'supplier_headers' => [
                'yarn' => $request->input('yarn_supplier_headers', $request->input('yarn_vendor_headers', [])),
                'woven' => $request->input('woven_supplier_headers', $request->input('woven_vendor_headers', []))
            ],
            'totals' => $finalTotals,
            'finalized_at' => now(),
        ]);

        return redirect()->route('requisitions.knit-woven.pivot')->with('success', 'Budget finalized successfully');
    }

    /**
     * List finalized pivot snapshots
     */
    public function pivotFinalizedIndex(Request $request)
    {
        $showDeleted = $request->get('show_deleted');
        if ($showDeleted && auth()->check() && (auth()->user()->hasRole(['Super Admin','Admin']) || auth()->user()->hasPermission('knit-woven-requisitions.delete'))) {
            $pivots = RequisitionPivot::onlyTrashed()->with('user')->orderByDesc('deleted_at')->paginate(20);
        } else {
            $pivots = RequisitionPivot::with('user')->orderByDesc('finalized_at')->paginate(20);
        }
        // Gather buyer IDs referenced in these pivots' filters so views can show fallback names
        $buyerIds = [];
        foreach ($pivots as $pivot) {
            if (is_array($pivot->filters ?? []) && isset($pivot->filters['buyer_id'])) {
                $bid = $pivot->filters['buyer_id'];
                if (is_array($bid)) {
                    foreach ($bid as $i) { if ($i) $buyerIds[] = $i; }
                } elseif ($bid) {
                    $buyerIds[] = $bid;
                }
            }
        }
        $buyerIds = array_unique($buyerIds);
        $buyers = [];
        if (count($buyerIds) > 0) {
            $buyers = Buyer::whereIn('id', $buyerIds)->get()->keyBy('id')->map(fn($b) => $b->name);
        }
        return view('apps.requisitions.knit-woven.pivot-finalized-index', compact('pivots', 'buyers'));
    }

    /**
     * Show a finalized pivot snapshot
     */
    public function pivotFinalizedShow($id)
    {
        // Allow viewing of trashed (soft-deleted) pivots via the show route
        $pivot = RequisitionPivot::with('user')->withTrashed()->findOrFail($id);
        // Compute a display name fallback if name is absent
        $displayName = $pivot->name;
        if (!$displayName) {
            $firstBuyerId = is_array($pivot->filters['buyer_id'] ?? []) && count($pivot->filters['buyer_id'] ?? []) ? ($pivot->filters['buyer_id'][0] ?? null) : ($pivot->filters['buyer_id'] ?? null);
            $buyerName = null;
            if ($firstBuyerId) {
                $buyer = Buyer::find($firstBuyerId);
                if ($buyer) $buyerName = $buyer->name;
            }
            $datePart = $pivot->finalized_at ? $pivot->finalized_at->format('j/n/Y') : now()->format('j/n/Y');
            $displayName = 'Pre-Budget' . ($buyerName ? ('-' . $buyerName) : '') . '-' . $datePart;
        }
        return view('apps.requisitions.knit-woven.pivot-finalized-show', compact('pivot', 'displayName'));
    }

    /**
     * Approve a finalized pivot
     */
    public function pivotApprove(Request $request, $id)
    {
        $pivot = RequisitionPivot::findOrFail($id);
        $this->authorize('approve', RequisitionPivot::class);
        $pivot->status = 'approved';
        $pivot->approved_by = Auth::id();
        $pivot->approved_at = now();
        $pivot->save();
        return redirect()->back()->with('success', 'Pivot snapshot approved');
    }

    /**
     * Reject a finalized pivot
     */
    public function pivotReject(Request $request, $id)
    {
        $pivot = RequisitionPivot::findOrFail($id);
        $this->authorize('approve', RequisitionPivot::class);
        $pivot->status = 'rejected';
        $pivot->approved_by = Auth::id();
        $pivot->approved_at = now();
        $pivot->approved_comment = $request->input('comment', null);
        $pivot->save();
        return redirect()->back()->with('success', 'Pivot snapshot rejected');
    }

    /**
     * Print a finalized pivot snapshot (server-rendered HTML for printing).
     */
    public function pivotFinalizedPrint($id)
    {
        // Allow printing of trashed (soft-deleted) pivots as well
        $pivot = RequisitionPivot::with('user')->withTrashed()->findOrFail($id);
        $displayName = $pivot->name;
        if (!$displayName) {
            $firstBuyerId = is_array($pivot->filters['buyer_id'] ?? []) && count($pivot->filters['buyer_id'] ?? []) ? ($pivot->filters['buyer_id'][0] ?? null) : ($pivot->filters['buyer_id'] ?? null);
            $buyerName = null;
            if ($firstBuyerId) {
                $buyer = Buyer::find($firstBuyerId);
                if ($buyer) $buyerName = $buyer->name;
            }
            $datePart = $pivot->finalized_at ? $pivot->finalized_at->format('j/n/Y') : now()->format('j/n/Y');
            $displayName = 'Pre-Budget' . ($buyerName ? ('-' . $buyerName) : '') . '-' . $datePart;
        }
        return view('apps.requisitions.knit-woven.pivot-finalized-print', compact('pivot', 'displayName'));
    }

    /**
     * Soft delete or permanently delete a finalized pivot
     */
    public function pivotFinalizedDelete(Request $request, $id)
    {
        $pivot = RequisitionPivot::withTrashed()->findOrFail($id);
        if ($pivot->trashed()) {
            $this->authorize('delete', RequisitionPivot::class);
            $pivot->forceDelete();
            return redirect()->route('requisitions.knit-woven.pivot.finalized.index')->with('success', 'Pivot snapshot permanently deleted');
        } else {
            $this->authorize('delete', $pivot);
            $pivot->delete();
            return redirect()->route('requisitions.knit-woven.pivot.finalized.index')->with('success', 'Pivot snapshot deleted');
        }
    }

    /**
     * Return pivot snapshot as JSON for the UI to load into pivot view.
     */
    public function pivotFinalizedJson($id)
    {
        // Return trashed items as well for UI rehydration/viewing
        $pivot = RequisitionPivot::withTrashed()->findOrFail($id);
        return response()->json([
            'id' => $pivot->id,
            'name' => $pivot->name,
            'finalized_at' => $pivot->finalized_at,
            'supplier_headers' => $pivot->supplier_headers ?? [],
            'rows' => $pivot->rows ?? [],
            'totals' => $pivot->totals ?? [],
        ]);
    }

    /**
     * Restore a trashed pivot snapshot
     */
    public function pivotFinalizedRestore(Request $request, $id)
    {
        $pivot = RequisitionPivot::withTrashed()->findOrFail($id);
        $this->authorize('restore', $pivot);
        $pivot->restore();
        return redirect()->back()->with('success', 'Pivot snapshot restored');
    }

    /**
     * Show trashed finalized pivots
     */
    public function pivotFinalizedTrash(Request $request)
    {
        $pivots = RequisitionPivot::onlyTrashed()->orderByDesc('deleted_at')->paginate(20);
        // Build buyers map for use in view when name is missing
        $buyerIds = [];
        foreach ($pivots as $pivot) {
            if (is_array($pivot->filters ?? []) && isset($pivot->filters['buyer_id'])) {
                $bid = $pivot->filters['buyer_id'];
                if (is_array($bid)) {
                    foreach ($bid as $i) { if ($i) $buyerIds[] = $i; }
                } elseif ($bid) {
                    $buyerIds[] = $bid;
                }
            }
        }
        $buyerIds = array_unique($buyerIds);
        $buyers = [];
        if (count($buyerIds) > 0) {
            $buyers = Buyer::whereIn('id', $buyerIds)->get()->keyBy('id')->map(fn($b) => $b->name);
        }
        return view('apps.requisitions.knit-woven.pivot-finalized-trash', compact('pivots', 'buyers'));
    }

    /**
     * Bulk restore trashed pivot snapshots
     */
    public function pivotFinalizedBulkRestore(Request $request)
    {
        $this->authorize('restore', RequisitionPivot::class);
        $request->validate(['ids' => 'required|array|min:1']);
        $ids = $request->input('ids', []);
        RequisitionPivot::withTrashed()->whereIn('id', $ids)->restore();
        return redirect()->route('requisitions.knit-woven.pivot.finalized.trash')->with('success', 'Selected pivot snapshots restored');
    }

    /**
     * Bulk permanently delete trashed pivot snapshots
     */
    public function pivotFinalizedBulkDelete(Request $request)
    {
        $this->authorize('delete', RequisitionPivot::class);
        $request->validate(['ids' => 'required|array|min:1']);
        $ids = $request->input('ids', []);
        RequisitionPivot::withTrashed()->whereIn('id', $ids)->forceDelete();
        return redirect()->back()->with('success', 'Selected pivot snapshots permanently deleted');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $factories = Factory::where('is_active', true)->orderBy('name')->get();
        $buyers = Buyer::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $seasons = Season::where('is_active', true)->orderBy('name')->get();
        $depts = Dept::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get();
        $gsms = Gsm::where('is_active', true)->orderBy('name')->get();
        $compositions = Composition::where('is_active', true)->orderBy('name')->get();
        $yarnCounts = YarnCount::where('is_active', true)->orderBy('name')->get();
        $yarnTypes = YarnType::where('is_active', true)->orderBy('name')->get();
        $parts = Part::where('is_active', true)->orderBy('name')->get();
        $orderTypes = OrderType::where('is_active', true)->orderBy('name')->get();
        $fabricTypes = FabricType::where('is_active', true)->orderBy('name')->get();

        return view('apps.requisitions.knit-woven.create', compact(
            'factories',
            'buyers',
            'brands',
            'seasons',
            'depts',
            'items',
            'gsms',
            'compositions',
            'yarnCounts',
            'yarnTypes',
            'parts',
            'orderTypes',
            'fabricTypes'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'rows' => 'required|array|min:1',
            'rows.*.entry_type' => 'required|in:knit,woven',
            'rows.*.cad_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        DB::transaction(function () use ($request) {
            // Compute ONE global serial number for this whole submission
            $currentMax = max(
                (int) KnitYarnRequisition::max('sl'),
                (int) WovenFabricRequisition::max('sl')
            );
            $entrySerial = $currentMax ? $currentMax + 1 : 1;
            foreach ($request->rows as $index => $row) {
                $entryType = $row['entry_type'] ?? 'knit';
                
                // Prepare data
                $data = [
                    'factory_id' => $row['factory_id'] ?? null,
                    'buyer_id' => $row['buyer_id'] ?? null,
                    'brand_id' => $row['brand_id'] ?? null,
                    'season_id' => $row['season_id'] ?? null,
                    'dept_id' => $row['dept_id'] ?? null,
                    'item_id' => $row['item_id'] ?? null,
                    'gsm_id' => $row['gsm_id'] ?? null,
                    'delivery_date' => $row['delivery_date'] ?? null,
                    'order_booking_date' => $row['order_booking_date'] ?? null,
                    'po_wise_rfi_sd_date' => $row['po_wise_rfi_sd_date'] ?? null,
                    'yarn_booking_date' => $row['yarn_booking_date'] ?? null,
                    'no_of_style' => $row['no_of_style'] ?? null,
                    'style' => $row['style'] ?? null,
                    'order_type' => $row['order_type'] ?? null,
                    'job_no' => $row['job_no'] ?? null,
                    'contract_number' => $row['contract_number'] ?? null,
                    'wash' => $row['wash'] ?? null,
                    'order_color' => $row['order_color'] ?? null,
                    'fabric_type' => $row['fabric_type'] ?? null,
                    'fabrication' => $row['fabrication'] ?? null,
                    'parts' => $row['parts'] ?? null,
                    'yarn_type' => $row['yarn_type'] ?? null,
                    'yarn_count' => $row['yarn_count'] ?? null,
                    'composition' => $row['composition'] ?? null,
                    'order_qty' => $row['order_qty'] ?? 0,
                    'fob_price' => $row['fob_price'] ?? 0,
                    'fob_value' => $row['fob_value'] ?? 0,
                    'quantity_pcs' => $row['quantity_pcs'] ?? 0,
                    'cutting_percentage' => $row['cutting_percentage'] ?? 0,
                    'qty_with_percentage' => $row['qty_with_percentage'] ?? 0,
                    'cad_consumption' => $row['cad_consumption'] ?? 0,
                    'process_loss_percentage' => $row['process_loss_percentage'] ?? 0,
                    'cad_with_process_loss' => $row['cad_with_process_loss'] ?? 0,
                    'feeding_percentage' => $row['feeding_percentage'] ?? 0,
                    'sample_yarn' => $row['sample_yarn'] ?? 0,
                    'bulk_yarn' => $row['bulk_yarn'] ?? 0,
                    'total_req_yarn' => $row['total_req_yarn'] ?? 0,
                    'greige_fabric' => $row['greige_fabric'] ?? 0,
                    'stock_yarn' => $row['stock_yarn'] ?? 0,
                    'is_active' => true,
                ];

                // Handle CAD image upload
                if (isset($row['cad_image']) && $request->hasFile("rows.{$index}.cad_image")) {
                    $file = $request->file("rows.{$index}.cad_image");
                    $path = $file->store('cad_images', 'public');
                    $data['cad_image'] = $path;
                }

                // Assign the same global serial to all rows for this submission
                $data['sl'] = $entrySerial;

                // Save to appropriate table based on entry type
                if ($entryType === 'knit') {
                    KnitYarnRequisition::create($data);
                } else {
                    WovenFabricRequisition::create($data);
                }
            }
        });

        return redirect()->route('requisitions.knit-woven.index')
            ->with('success', 'Requisitions saved successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Try to find in knit table first
        $requisition = KnitYarnRequisition::with(['factory', 'buyer', 'brand', 'season', 'dept', 'item', 'gsm'])
            ->find($id);
        
        if ($requisition) {
            $entryType = 'knit';
        } else {
            // Try woven table
            $requisition = WovenFabricRequisition::with(['factory', 'buyer', 'brand', 'season', 'dept', 'item', 'gsm'])
                ->findOrFail($id);
            $entryType = 'woven';
        }

        return view('apps.requisitions.knit-woven.show', compact('requisition', 'entryType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Try to find in knit table first
        $requisition = KnitYarnRequisition::find($id);
        
        if ($requisition) {
            $entryType = 'knit';
        } else {
            // Try woven table
            $requisition = WovenFabricRequisition::findOrFail($id);
            $entryType = 'woven';
        }

        $factories = Factory::where('is_active', true)->orderBy('name')->get();
        $buyers = Buyer::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $seasons = Season::where('is_active', true)->orderBy('name')->get();
        $depts = Dept::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get();
        $gsms = Gsm::where('is_active', true)->orderBy('name')->get();
        $compositions = Composition::where('is_active', true)->orderBy('name')->get();
        $yarnCounts = YarnCount::where('is_active', true)->orderBy('name')->get();
        $yarnTypes = YarnType::where('is_active', true)->orderBy('name')->get();
        $parts = Part::where('is_active', true)->orderBy('name')->get();

        return view('apps.requisitions.knit-woven.edit', compact(
            'requisition',
            'entryType',
            'factories',
            'buyers',
            'brands',
            'seasons',
            'depts',
            'items',
            'gsms',
            'compositions',
            'yarnCounts',
            'yarnTypes',
            'parts'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'entry_type' => 'required|in:knit,woven',
            'cad_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $entryType = $request->entry_type;

        // Find the requisition
        if ($entryType === 'knit') {
            $requisition = KnitYarnRequisition::findOrFail($id);
        } else {
            $requisition = WovenFabricRequisition::findOrFail($id);
        }

        // Prepare data
        $data = [
            'factory_id' => $request->factory_id,
            'buyer_id' => $request->buyer_id,
            'brand_id' => $request->brand_id,
            'season_id' => $request->season_id,
            'dept_id' => $request->dept_id,
            'item_id' => $request->item_id,
            'gsm_id' => $request->gsm_id,
            'delivery_date' => $request->delivery_date,
            'order_booking_date' => $request->order_booking_date,
            'po_wise_rfi_sd_date' => $request->po_wise_rfi_sd_date,
            'yarn_booking_date' => $request->yarn_booking_date,
            'no_of_style' => $request->no_of_style,
            'style' => $request->style,
            'order_type' => $request->order_type,
            'job_no' => $request->job_no,
            'contract_number' => $request->contract_number,
            'wash' => $request->wash,
            'order_color' => $request->order_color,
            'fabric_type' => $request->fabric_type,
            'fabrication' => $request->fabrication,
            'parts' => $request->parts,
            'yarn_type' => $request->yarn_type,
            'yarn_count' => $request->yarn_count,
            'composition' => $request->composition,
            'order_qty' => $request->order_qty ?? 0,
            'fob_price' => $request->fob_price ?? 0,
            'fob_value' => $request->fob_value ?? 0,
            'quantity_pcs' => $request->quantity_pcs ?? 0,
            'cutting_percentage' => $request->cutting_percentage ?? 0,
            'qty_with_percentage' => $request->qty_with_percentage ?? 0,
            'cad_consumption' => $request->cad_consumption ?? 0,
            'process_loss_percentage' => $request->process_loss_percentage ?? 0,
            'cad_with_process_loss' => $request->cad_with_process_loss ?? 0,
            'feeding_percentage' => $request->feeding_percentage ?? 0,
            'sample_yarn' => $request->sample_yarn ?? 0,
            'bulk_yarn' => $request->bulk_yarn ?? 0,
            'total_req_yarn' => $request->total_req_yarn ?? 0,
            'greige_fabric' => $request->greige_fabric ?? 0,
            'stock_yarn' => $request->stock_yarn ?? 0,
        ];

        // Handle CAD image upload
        if ($request->hasFile('cad_image')) {
            // Delete old image
            if ($requisition->cad_image) {
                Storage::disk('public')->delete($requisition->cad_image);
            }
            
            $path = $request->file('cad_image')->store('cad_images', 'public');
            $data['cad_image'] = $path;
        }

        $requisition->update($data);

        return redirect()->route('requisitions.knit-woven.index')
            ->with('success', 'Requisition updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Try to find and delete from knit table first
        $requisition = KnitYarnRequisition::find($id);
        
        if ($requisition) {
            if ($requisition->cad_image) {
                Storage::disk('public')->delete($requisition->cad_image);
            }
            $requisition->delete();
        } else {
            // Try woven table
            $requisition = WovenFabricRequisition::findOrFail($id);
            if ($requisition->cad_image) {
                Storage::disk('public')->delete($requisition->cad_image);
            }
            $requisition->delete();
        }

        return redirect()->route('requisitions.knit-woven.index')
            ->with('success', 'Requisition deleted successfully!');
    }

    /**
     * Bulk copy selected requisitions
     */
    public function bulkCopy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'types' => 'required|array|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // Start from the GLOBAL max serial across both tables
            $currentMax = max(
                (int) KnitYarnRequisition::max('sl'),
                (int) WovenFabricRequisition::max('sl')
            );

            // Batch rule: one copy operation = one new serial for ALL new rows created now
            $newSerial = $currentMax + 1; // compute ONCE per batch

            foreach ($request->ids as $index => $id) {
                $type = $request->types[$index] ?? null;

                if ($type === 'knit') {
                    $knit = KnitYarnRequisition::find($id);
                    if ($knit) {
                        $copy = $knit->replicate();
                        $copy->style = $knit->style . ' (Copy)';
                        $copy->sl = $newSerial; // all copies in this batch share the same serial
                        $copy->save();
                    }
                } elseif ($type === 'woven') {
                    $woven = WovenFabricRequisition::find($id);
                    if ($woven) {
                        $copy = $woven->replicate();
                        $copy->style = $woven->style . ' (Copy)';
                        $copy->sl = $newSerial; // all copies in this batch share the same serial
                        $copy->save();
                    }
                }
            }
        });

        return redirect()->route('requisitions.knit-woven.index')->with('success', 'Requisitions copied successfully');
    }

    /**
     * Bulk delete selected requisitions
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'types' => 'required|array|min:1',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->ids as $index => $id) {
                $type = $request->types[$index] ?? null;
                
                if ($type === 'knit') {
                    $knit = KnitYarnRequisition::find($id);
                    if ($knit) {
                        if ($knit->cad_image) {
                            Storage::disk('public')->delete($knit->cad_image);
                        }
                        $knit->delete();
                    }
                } elseif ($type === 'woven') {
                    $woven = WovenFabricRequisition::find($id);
                    if ($woven) {
                        if ($woven->cad_image) {
                            Storage::disk('public')->delete($woven->cad_image);
                        }
                        $woven->delete();
                    }
                }
            }
        });

        return redirect()->route('requisitions.knit-woven.index')->with('success', 'Requisitions deleted successfully');
    }

    /**
     * Bulk update requisitions from inline editing
     */
    public function bulkUpdate(Request $request)
    {
        // Support two payload shapes: 'rows' (form post) and 'updates' (AJAX JSON)
        if ($request->has('rows') && is_array($request->rows)) {
            // Validate rows and file types
            $validationRules = [
                'rows' => 'required|array|min:1',
                'rows.*.entry_type' => 'nullable|in:knit,woven',
                'rows.*.cad_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048'
            ];
            $request->validate($validationRules);

            $rows = $request->rows;
            DB::transaction(function () use ($rows, $request) {
                foreach ($rows as $id => $data) {
                    // Determine table by entry_type if provided
                    $entryType = $data['entry_type'] ?? null;
                    unset($data['id'], $data['entry_type']);

                    // Handle CAD image file upload for each row if provided
                    if ($request->hasFile("rows.{$id}.cad_image")) {
                        $file = $request->file("rows.{$id}.cad_image");
                        if ($file && $file->isValid()) {
                            // Store file and set path
                            $path = $file->store('cad_images', 'public');
                            $data['cad_image'] = $path;
                        }
                    }

                    if ($entryType === 'knit') {
                        if ($model = KnitYarnRequisition::find($id)) {
                            // Delete old file if a new one was uploaded
                            if (isset($data['cad_image']) && $model->cad_image) {
                                Storage::disk('public')->delete($model->cad_image);
                            }
                            $model->update($data);
                        }
                    } elseif ($entryType === 'woven') {
                        if ($model = WovenFabricRequisition::find($id)) {
                            if (isset($data['cad_image']) && $model->cad_image) {
                                Storage::disk('public')->delete($model->cad_image);
                            }
                            $model->update($data);
                        }
                    } else {
                        // Fallback: try both
                        if ($model = KnitYarnRequisition::find($id)) {
                            if (isset($data['cad_image']) && $model->cad_image) {
                                Storage::disk('public')->delete($model->cad_image);
                            }
                            $model->update($data);
                        } elseif ($model = WovenFabricRequisition::find($id)) {
                            if (isset($data['cad_image']) && $model->cad_image) {
                                Storage::disk('public')->delete($model->cad_image);
                            }
                            $model->update($data);
                        }
                    }
                }
            });
            return redirect()->back()->with('success', 'Changes saved successfully');
        }

        // Legacy AJAX JSON payload support
        $request->validate([
            'updates' => 'required|array|min:1',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->updates as $update) {
                $id = $update['id'];
                $entryType = $update['entry_type'] ?? null;
                unset($update['id'], $update['entry_type']);
                
                if ($entryType === 'knit') {
                    if ($model = KnitYarnRequisition::find($id)) {
                        $model->update($update);
                    }
                } elseif ($entryType === 'woven') {
                    if ($model = WovenFabricRequisition::find($id)) {
                        $model->update($update);
                    }
                } else {
                    // Fallback: try both
                    if ($model = KnitYarnRequisition::find($id)) {
                        $model->update($update);
                    } elseif ($model = WovenFabricRequisition::find($id)) {
                        $model->update($update);
                    }
                }
            }
        });

        return response()->json(['success' => true, 'message' => 'Requisitions updated successfully']);
    }

    /**
     * Print requisitions based on filters
     */
    public function print(Request $request)
    {
        // Same filtering logic as index method
        $buyerIds = $request->input('buyer_id', []);
        $brandIds = $request->input('brand_id', []);
        $styles = $request->input('style', []);
        $itemIds = $request->input('item_id', []);
        $jobNumbers = $request->input('job_no', []);
        $contractNumbers = $request->input('contract_number', []);
        $entryDateFrom = $request->input('entry_date_from');
        $entryDateTo = $request->input('entry_date_to');
        $deliveryDateFrom = $request->input('delivery_date_from');
        $deliveryDateTo = $request->input('delivery_date_to');
        $orderBookingDateFrom = $request->input('order_booking_date_from');
        $orderBookingDateTo = $request->input('order_booking_date_to');
        $rfiSdDateFrom = $request->input('rfi_sd_date_from');
        $rfiSdDateTo = $request->input('rfi_sd_date_to');
        $yarnBookingDateFrom = $request->input('yarn_booking_date_from');
        $yarnBookingDateTo = $request->input('yarn_booking_date_to');

        // Get visible columns from request
        $visibleColumnsJson = $request->input('visible_columns');
        $visibleColumns = [];
        
        if ($visibleColumnsJson) {
            $visibleColumns = json_decode($visibleColumnsJson, true) ?: [];
        }

        // Define all available columns matching the exact order in index table
        $allColumns = [
            0 => ['key' => 'checkbox', 'name' => 'Select', 'field' => null],
            1 => ['key' => 'sl', 'name' => 'S/L', 'field' => 'sl'],
            2 => ['key' => 'actions', 'name' => 'Actions', 'field' => null],
            3 => ['key' => 'entry_type', 'name' => 'Entry Type', 'field' => 'entry_type'],
            4 => ['key' => 'factory', 'name' => 'Factory', 'field' => 'factory'],
            5 => ['key' => 'buyer', 'name' => 'Buyer', 'field' => 'buyer'],
            6 => ['key' => 'brand', 'name' => 'Brand', 'field' => 'brand'],
            7 => ['key' => 'season', 'name' => 'Season', 'field' => 'season'],
            8 => ['key' => 'delivery_date', 'name' => 'Delivery Date', 'field' => 'delivery_date'],
            9 => ['key' => 'order_booking_date', 'name' => 'Order Booking Date', 'field' => 'order_booking_date'],
            10 => ['key' => 'po_wise_rfi_sd_date', 'name' => 'PO-wise RFI/SD Date', 'field' => 'po_wise_rfi_sd_date'],
            11 => ['key' => 'yarn_booking_date', 'name' => 'Yarn Booking Date', 'field' => 'yarn_booking_date'],
            12 => ['key' => 'no_of_style', 'name' => 'No of Style', 'field' => 'no_of_style'],
            13 => ['key' => 'style', 'name' => 'Style', 'field' => 'style'],
            14 => ['key' => 'order_type', 'name' => 'Order Type', 'field' => 'order_type'],
            15 => ['key' => 'job_no', 'name' => 'Job No', 'field' => 'job_no'],
            16 => ['key' => 'contract_number', 'name' => 'Contract No.', 'field' => 'contract_number'],
            17 => ['key' => 'dept', 'name' => 'Dept', 'field' => 'dept'],
            18 => ['key' => 'cad_image', 'name' => 'Artwork', 'field' => 'cad_image'],
            19 => ['key' => 'item', 'name' => 'Item', 'field' => 'item'],
            20 => ['key' => 'wash', 'name' => 'Wash', 'field' => 'wash'],
            21 => ['key' => 'order_color', 'name' => 'Order Color', 'field' => 'order_color'],
            22 => ['key' => 'fabric_type', 'name' => 'Fabric Type', 'field' => 'fabric_type'],
            23 => ['key' => 'fabrication', 'name' => 'Fabrication', 'field' => 'fabrication'],
            24 => ['key' => 'gsm', 'name' => 'GSM', 'field' => 'gsm'],
            25 => ['key' => 'parts', 'name' => 'Parts', 'field' => 'parts'],
            26 => ['key' => 'yarn_type', 'name' => 'Yarn Type', 'field' => 'yarn_type'],
            27 => ['key' => 'yarn_count', 'name' => 'Yarn Count', 'field' => 'yarn_count'],
            28 => ['key' => 'composition', 'name' => 'Composition', 'field' => 'composition'],
            29 => ['key' => 'order_qty', 'name' => 'Order Qty', 'field' => 'order_qty'],
            30 => ['key' => 'fob_price', 'name' => 'FOB Price', 'field' => 'fob_price'],
            31 => ['key' => 'fob_value', 'name' => 'FOB Value', 'field' => 'fob_value'],
            32 => ['key' => 'quantity_pcs', 'name' => 'Quantity Pcs', 'field' => 'quantity_pcs'],
            33 => ['key' => 'cutting_percentage', 'name' => 'Cutting %', 'field' => 'cutting_percentage'],
            34 => ['key' => 'qty_with_percentage', 'name' => 'Qty with %', 'field' => 'qty_with_percentage'],
            35 => ['key' => 'cad_consumption', 'name' => 'CAD/CON', 'field' => 'cad_consumption'],
            36 => ['key' => 'process_loss_percentage', 'name' => 'Process Loss %', 'field' => 'process_loss_percentage'],
            37 => ['key' => 'cad_with_process_loss', 'name' => 'CAD with Process Loss', 'field' => 'cad_with_process_loss'],
            38 => ['key' => 'feeding_percentage', 'name' => 'Feeding %', 'field' => 'feeding_percentage'],
            39 => ['key' => 'sample_yarn', 'name' => 'Sample Yarn', 'field' => 'sample_yarn'],
            40 => ['key' => 'bulk_yarn', 'name' => 'Bulk Yarn', 'field' => 'bulk_yarn'],
            41 => ['key' => 'total_req_yarn', 'name' => 'Total Req Yarn', 'field' => 'total_req_yarn'],
            42 => ['key' => 'greige_fabric', 'name' => 'Greige Fabric', 'field' => 'greige_fabric'],
            43 => ['key' => 'stock_yarn', 'name' => 'Stock Yarn', 'field' => 'stock_yarn'],
            44 => ['key' => 'entry_date', 'name' => 'Entry Date', 'field' => 'created_at'],
        ];

        // Filter columns to show only visible ones (exclude checkbox and actions)
        $columnsToShow = [];
        if (!empty($visibleColumns)) {
            foreach ($visibleColumns as $columnIndex) {
                if (isset($allColumns[$columnIndex]) && 
                    $allColumns[$columnIndex]['key'] !== 'checkbox' && 
                    $allColumns[$columnIndex]['key'] !== 'actions') {
                    $columnsToShow[] = $allColumns[$columnIndex];
                }
            }
        } else {
            // If no visible columns specified, show all columns except checkbox and actions
            foreach ($allColumns as $column) {
                if ($column['key'] !== 'checkbox' && $column['key'] !== 'actions') {
                    $columnsToShow[] = $column;
                }
            }
        }

        // Build combined query with same filters as index
        // Use raw DB::table selects for print union to ensure consistent column names and avoid selecting non-existent columns like 'item' or 'season'
        $knitQuery = DB::table('knit_yarn_requisitions as k')->select([
            'k.id', 'k.sl', DB::raw("'knit' as entry_type"), 'k.factory_id', 'k.buyer_id', 'k.brand_id', 'k.season_id', 'k.dept_id', 'k.item_id', 'k.gsm_id', 'k.delivery_date', 'k.order_booking_date', 'k.po_wise_rfi_sd_date', 'k.yarn_booking_date', 'k.no_of_style', 'k.style', 'k.order_type', 'k.job_no', 'k.contract_number', 'k.cad_image', 'k.wash', 'k.order_color', 'k.fabric_type', 'k.fabrication', 'k.parts', 'k.yarn_type', 'k.yarn_count', 'k.composition', 'k.order_qty', 'k.fob_price', 'k.fob_value', 'k.quantity_pcs', 'k.cutting_percentage', 'k.qty_with_percentage', 'k.cad_consumption', 'k.process_loss_percentage', 'k.cad_with_process_loss', 'k.feeding_percentage', 'k.sample_yarn', 'k.bulk_yarn', 'k.total_req_yarn', 'k.greige_fabric', 'k.stock_yarn', 'k.is_active', 'k.created_at', 'k.updated_at'
        ]);

        $wovenQuery = DB::table('woven_fabric_requisitions as w')->select([
            'w.id', 'w.sl', DB::raw("'woven' as entry_type"), 'w.factory_id', 'w.buyer_id', 'w.brand_id', 'w.season_id', 'w.dept_id', 'w.item_id', 'w.gsm_id', 'w.delivery_date', 'w.order_booking_date', 'w.po_wise_rfi_sd_date', 'w.yarn_booking_date', 'w.no_of_style', 'w.style', 'w.order_type', 'w.job_no', 'w.contract_number', 'w.cad_image', 'w.wash', 'w.order_color', 'w.fabric_type', 'w.fabrication', 'w.parts', 'w.yarn_type', 'w.yarn_count', 'w.composition', 'w.order_qty', 'w.fob_price', 'w.fob_value', 'w.quantity_pcs', 'w.cutting_percentage', 'w.qty_with_percentage', 'w.cad_consumption', 'w.process_loss_percentage', 'w.cad_with_process_loss', 'w.feeding_percentage', 'w.sample_yarn', 'w.bulk_yarn', 'w.total_req_yarn', 'w.greige_fabric', 'w.stock_yarn', 'w.is_active', 'w.created_at', 'w.updated_at'
        ]);

        // Apply filters to both queries
        foreach ([$knitQuery, $wovenQuery] as $query) {
            if (!empty($buyerIds)) {
                $query->whereIn('buyer_id', $buyerIds);
            }
            if (!empty($brandIds)) {
                $query->whereIn('brand_id', $brandIds);
            }
            if (!empty($styles)) {
                $query->whereIn('style', $styles);
            }
            if (!empty($itemIds)) {
                $query->whereIn('item_id', $itemIds);
            }
            if (!empty($jobNumbers)) {
                $query->whereIn('job_no', $jobNumbers);
            }
            if (!empty($contractNumbers)) {
                $query->whereIn('contract_number', $contractNumbers);
            }
            if ($entryDateFrom) {
                $query->whereDate('created_at', '>=', $entryDateFrom);
            }
            if ($entryDateTo) {
                $query->whereDate('created_at', '<=', $entryDateTo);
            }
            if ($deliveryDateFrom) {
                $query->whereDate('delivery_date', '>=', $deliveryDateFrom);
            }
            if ($deliveryDateTo) {
                $query->whereDate('delivery_date', '<=', $deliveryDateTo);
            }
            if ($orderBookingDateFrom) {
                $query->whereDate('order_booking_date', '>=', $orderBookingDateFrom);
            }
            if ($orderBookingDateTo) {
                $query->whereDate('order_booking_date', '<=', $orderBookingDateTo);
            }
            if ($rfiSdDateFrom) {
                $query->whereDate('po_wise_rfi_sd_date', '>=', $rfiSdDateFrom);
            }
            if ($rfiSdDateTo) {
                $query->whereDate('po_wise_rfi_sd_date', '<=', $rfiSdDateTo);
            }
            if ($yarnBookingDateFrom) {
                $query->whereDate('yarn_booking_date', '>=', $yarnBookingDateFrom);
            }
            if ($yarnBookingDateTo) {
                $query->whereDate('yarn_booking_date', '<=', $yarnBookingDateTo);
            }
        }

        // Combine and get results: use raw unionAll for DB builders and merge bindings
        $union = $knitQuery->unionAll($wovenQuery);
        $rawUnionSql = "({$union->toSql()}) as combined_results";
        $requisitions = DB::table(DB::raw($rawUnionSql))->mergeBindings($union)->orderBy('sl')->get();

        // Hydrate each union row into an Eloquent model where possible so blade
        // can rely on relationships like $req->item, $req->buyer, etc.
        $knitIds = $requisitions->where('entry_type', 'knit')->pluck('id')->unique()->toArray();
        $wovenIds = $requisitions->where('entry_type', 'woven')->pluck('id')->unique()->toArray();

        $knitModels = collect();
        $wovenModels = collect();
        if (!empty($knitIds)) {
            $knitModels = KnitYarnRequisition::with(['factory', 'buyer', 'brand', 'season', 'dept', 'item', 'gsm'])
                ->whereIn('id', $knitIds)->get()->keyBy('id');
        }
        if (!empty($wovenIds)) {
            $wovenModels = WovenFabricRequisition::with(['factory', 'buyer', 'brand', 'season', 'dept', 'item', 'gsm'])
                ->whereIn('id', $wovenIds)->get()->keyBy('id');
        }

        $hydrated = $requisitions->map(function ($row) use ($knitModels, $wovenModels) {
            if (isset($row->id) && isset($row->entry_type)) {
                if ($row->entry_type === 'knit' && $knitModels->has($row->id)) {
                    $m = $knitModels->get($row->id);
                    $m->entry_type = 'knit';
                    return $m;
                }
                if ($row->entry_type === 'woven' && $wovenModels->has($row->id)) {
                    $m = $wovenModels->get($row->id);
                    $m->entry_type = 'woven';
                    return $m;
                }
            }

            // Fallback - keep raw row but ensure expected relationship properties exist
            $row->factory = $row->factory ?? null;
            $row->buyer = $row->buyer ?? null;
            $row->brand = $row->brand ?? null;
            $row->season = $row->season ?? null;
            $row->dept = $row->dept ?? null;
            $row->item = $row->item ?? null;
            $row->gsm = $row->gsm ?? null;
            // Cast created_at to Carbon if present (blade expects a date object)
            if (isset($row->created_at) && is_string($row->created_at)) {
                try {
                    $row->created_at = \Carbon\Carbon::parse($row->created_at);
                } catch (\Exception $e) {
                    // ignore if parse fails and keep original string
                }
            }
            return $row;
        });

        // Group by style for organized display (use hydrated models/rows)
        $groupedRequisitions = $hydrated->groupBy('style');

        // Calculate totals using hydrated set
        $totalOrderQty = $hydrated->sum('order_qty');
        $totalSampleYarn = $hydrated->sum('sample_yarn');
        $totalBulkYarn = $hydrated->sum('bulk_yarn');
        $totalReqYarn = $hydrated->sum('total_req_yarn');

        // Also compute totals per-entry-type so we can show proper units (kg vs yds) in the print view
        $totalSampleYarnKnit = $hydrated->where('entry_type', 'knit')->sum('sample_yarn');
        $totalBulkYarnKnit = $hydrated->where('entry_type', 'knit')->sum('bulk_yarn');
        $totalReqYarnKnit = $hydrated->where('entry_type', 'knit')->sum('total_req_yarn');

        $totalSampleYarnWoven = $hydrated->where('entry_type', 'woven')->sum('sample_yarn');
        $totalBulkYarnWoven = $hydrated->where('entry_type', 'woven')->sum('bulk_yarn');
        $totalReqYarnWoven = $hydrated->where('entry_type', 'woven')->sum('total_req_yarn');

        // Get buyer and brand names for header
        $buyerNames = [];
        $brandNames = [];
        
        if (!empty($buyerIds)) {
            $buyerNames = Buyer::whereIn('id', $buyerIds)->pluck('name')->toArray();
        }
        
        if (!empty($brandIds)) {
            $brandNames = Brand::whereIn('id', $brandIds)->pluck('name')->toArray();
        }

        $buyerName = !empty($buyerNames) ? implode(', ', $buyerNames) : 'All Buyers';
        $brandName = !empty($brandNames) ? implode(', ', $brandNames) : 'All Brands';

        return view('apps.requisitions.knit-woven.print', compact(
            'groupedRequisitions',
            'totalOrderQty',
            'totalSampleYarn', 
            'totalBulkYarn',
            'totalReqYarn',
            'buyerName',
            'brandName',
            'columnsToShow',
            'totalSampleYarnKnit',
            'totalBulkYarnKnit',
            'totalReqYarnKnit',
            'totalSampleYarnWoven',
            'totalBulkYarnWoven',
            'totalReqYarnWoven'
        ));
    }

    /**
     * Get totals via AJAX
     */
    public function getTotals(Request $request)
    {
        // Get filter parameters - same as index method
        $buyerIds = $request->input('buyer_id', []);
        $brandIds = $request->input('brand_id', []);
        $deptIds = $request->input('dept_id', []);
        $orderTypes = $request->input('order_type', []);
        $items = $request->input('item', []);
        $fabricTypes = $request->input('fabric_type', []);
        $seasons = $request->input('season', []);
        $styles = $request->input('style', []);
        $orderNumbers = $request->input('order_number', []);
        $yarnBookingDateFrom = $request->input('yarn_booking_date_from');
        $yarnBookingDateTo = $request->input('yarn_booking_date_to');
        $exFactoryDateFrom = $request->input('ex_factory_date_from');
        $exFactoryDateTo = $request->input('ex_factory_date_to');
        $rfiSdDateFrom = $request->input('rfi_sd_date_from');
        $rfiSdDateTo = $request->input('rfi_sd_date_to');

        // Build knit/woven queries using raw DB query builder for totals (to avoid mutating Eloquent builders)
        $knitQuery = DB::table('knit_yarn_requisitions as k')->select([
            'k.sl',
            DB::raw("'knit' as type"),
            'k.order_type',
            'k.item_id as item_id',
            'k.season_id as season_id',
            'k.style',
            'k.job_no',
            'k.fob_value',
            'k.sample_yarn',
            'k.bulk_yarn',
            'k.total_req_yarn'
        ]);
                            
        $wovenQuery = DB::table('woven_fabric_requisitions as w')->select([
            'w.sl',
            DB::raw("'woven' as type"),
                                    // If new cad_image is uploaded, remove the old file
            
            'w.item_id as item_id',
            'w.season_id as season_id',
            'w.style',
            
            'w.order_qty',
            'w.fob_value',
            'w.sample_yarn',
            'w.bulk_yarn',
            
        ]);
            
        // Apply raw filters to both - fill in missing params with sensible defaults
        $this->applyRawFilters($knitQuery, $buyerIds, $brandIds, $styles, $items, $orderNumbers, [], null, null, null, null, null, null, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);
        $this->applyRawFilters($wovenQuery, $buyerIds, $brandIds, $styles, $items, $orderNumbers, [], null, null, null, null, null, null, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo);

        // Get totals using union query
        // Clone the queries before performing a union to avoid mutating the original builders
        $unionQuery = (clone $knitQuery)->unionAll((clone $wovenQuery));
        // When building a raw subquery, ensure correct binding merging
        $totalsQuery = DB::table(DB::raw("({$unionQuery->toSql()}) as union_table"))
            ->mergeBindings($unionQuery);

        $totalsResult = $totalsQuery->select(
            DB::raw('COUNT(DISTINCT style) as total_styles'),
            DB::raw('SUM(order_qty) as total_order_qty'),
            DB::raw('SUM(fob_value) as total_fob_value'),
            DB::raw('SUM(sample_yarn) as total_sample_yarn'),
            DB::raw('SUM(bulk_yarn) as total_bulk_yarn'),
            DB::raw('SUM(total_req_yarn) as total_req_yarn')
        )->first();

        $totals = [
            'totalStyles' => $totalsResult->total_styles ?? 0,
            'totalOrderQty' => $totalsResult->total_order_qty ?? 0,
            'totalFobValue' => $totalsResult->total_fob_value ?? 0,
            'totalSampleYarn' => $totalsResult->total_sample_yarn ?? 0,
            'totalBulkYarn' => $totalsResult->total_bulk_yarn ?? 0,
            'totalReqYarn' => $totalsResult->total_req_yarn ?? 0,
        ];

        return response()->json($totals);
    }

    /**
     * Apply standard filters to an Eloquent query builder for requisitions.
     */
    protected function applyFilters($query, $buyerIds, $brandIds, $deptIds, $orderTypes, $items, $fabricTypes, $seasons, $styles, $orderNumbers, $yarnBookingDateFrom, $yarnBookingDateTo, $exFactoryDateFrom, $exFactoryDateTo, $rfiSdDateFrom, $rfiSdDateTo)
    {
        if (!empty($buyerIds)) {
            $query->whereIn('buyer_id', (array)$buyerIds);
        }
        if (!empty($brandIds)) {
            $query->whereIn('brand_id', (array)$brandIds);
        }
        if (!empty($deptIds)) {
            $query->whereIn('dept_id', (array)$deptIds);
        }
        if (!empty($orderTypes)) {
            $query->whereIn('order_type', (array)$orderTypes);
        }
        if (!empty($items)) {
            $query->whereIn('item_id', (array)$items);
        }
        if (!empty($fabricTypes)) {
            $query->whereIn('fabric_type', (array)$fabricTypes);
        }
        if (!empty($seasons)) {
            $query->whereIn('season_id', (array)$seasons);
        }
        if (!empty($styles)) {
            $query->whereIn('style', (array)$styles);
        }
        if (!empty($orderNumbers)) {
            // Map to job_no as the primary order identifier used in the index
            $query->whereIn('job_no', (array)$orderNumbers);
        }
        if ($yarnBookingDateFrom) {
            $query->whereDate('yarn_booking_date', '>=', $yarnBookingDateFrom);
        }
        if ($yarnBookingDateTo) {
            $query->whereDate('yarn_booking_date', '<=', $yarnBookingDateTo);
        }
        if ($exFactoryDateFrom) {
            $query->whereDate('ex_factory_date', '>=', $exFactoryDateFrom);
        }
        if ($exFactoryDateTo) {
            $query->whereDate('ex_factory_date', '<=', $exFactoryDateTo);
        }
        if ($rfiSdDateFrom) {
            $query->whereDate('po_wise_rfi_sd_date', '>=', $rfiSdDateFrom);
        }
        if ($rfiSdDateTo) {
            $query->whereDate('po_wise_rfi_sd_date', '<=', $rfiSdDateTo);
        }
        return $query;
    }

    /**
     * Apply filters to a raw Query Builder used in union queries.
     */
    protected function applyRawFilters($query, $buyerIds, $brandIds, $styles, $itemIds, $jobNumbers, $contractNumbers, $entryDateFrom, $entryDateTo, $deliveryDateFrom, $deliveryDateTo, $orderBookingDateFrom, $orderBookingDateTo, $rfiSdDateFrom, $rfiSdDateTo, $yarnBookingDateFrom, $yarnBookingDateTo)
    {
        if (!empty($buyerIds)) {
            $query->whereIn('buyer_id', (array)$buyerIds);
        }
        if (!empty($brandIds)) {
            $query->whereIn('brand_id', (array)$brandIds);
        }
        if (!empty($styles)) {
            $query->whereIn('style', (array)$styles);
        }
        if (!empty($itemIds)) {
            $query->whereIn('item_id', (array)$itemIds);
        }
        if (!empty($jobNumbers)) {
            $query->whereIn('job_no', (array)$jobNumbers);
        }
        if (!empty($contractNumbers)) {
            $query->whereIn('contract_number', (array)$contractNumbers);
        }
        if ($entryDateFrom) {
            $query->whereDate('created_at', '>=', $entryDateFrom);
        }
        if ($entryDateTo) {
            $query->whereDate('created_at', '<=', $entryDateTo);
        }
        if ($deliveryDateFrom) {
            $query->whereDate('delivery_date', '>=', $deliveryDateFrom);
        }
        if ($deliveryDateTo) {
            $query->whereDate('delivery_date', '<=', $deliveryDateTo);
        }
        if ($orderBookingDateFrom) {
            $query->whereDate('order_booking_date', '>=', $orderBookingDateFrom);
        }
        if ($orderBookingDateTo) {
            $query->whereDate('order_booking_date', '<=', $orderBookingDateTo);
        }
        if ($rfiSdDateFrom) {
            $query->whereDate('po_wise_rfi_sd_date', '>=', $rfiSdDateFrom);
        }
        if ($rfiSdDateTo) {
            $query->whereDate('po_wise_rfi_sd_date', '<=', $rfiSdDateTo);
        }
        if ($yarnBookingDateFrom) {
            $query->whereDate('yarn_booking_date', '>=', $yarnBookingDateFrom);
        }
        if ($yarnBookingDateTo) {
            $query->whereDate('yarn_booking_date', '<=', $yarnBookingDateTo);
        }
        return $query;
    }
}
