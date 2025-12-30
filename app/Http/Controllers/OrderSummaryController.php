<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderMasterBulkSaveRequest;
use App\Models\OrderMaster;
use App\Services\OrderSummary\FormulaEngine;
use App\Services\OrderSummary\ColumnPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// System Models
use App\Models\System\Factory;
use App\Models\Buyer;
use App\Models\Dept;
use App\Models\Brand;
use App\Models\ClassModel;
use App\Models\User;

// Style Models
use App\Models\Style\OrderType;
use App\Models\Style\Item;
use App\Models\Style\Season;

// PO Details Models
use App\Models\PODetails\Color;

// Delay Summary Models
use App\Models\DelaySummary\ReprintShipmentMode;

// Shipment Models
use App\Models\Shipments\ShipmentMode;
use App\Models\Shipments\ShipoutCondition;
use App\Models\Shipments\ShipmentStatus;
use App\Models\Shipments\PaymentRcvcStatus;

// Styling Details Models
use App\Models\StylingDetails\Embellishment;
use App\Models\StylingDetails\Zipper;
use App\Models\StylingDetails\Button;
use App\Models\StylingDetails\WovenTrim;
use App\Models\StylingDetails\ImportItem;

// Fabric Models
use App\Models\Fabrics\FabricType;
use App\Models\Fabrics\Composition;
use App\Models\Fabrics\DyeType;
use App\Models\Fabrics\FabricFinishType;
use App\Models\Fabrics\Aop;
use App\Models\Fabrics\WashInfoAtGarmenting;
use App\Models\Fabrics\Sustainability;
use App\Models\Fabrics\FabricStatus;

// Yarn Models
use App\Models\Yarns\Gsm;
use App\Models\Yarns\YarnMillName;
use App\Models\Yarns\YarnStatus;

// Price And Purchase Models
use App\Models\PriceAndPurchase\PriceStatus;
use App\Models\PriceAndPurchase\ShortOrderStatus;

// Trims Models
use App\Models\Trims\TrimStatus;

// Sample Status Models
use App\Models\SampleStatus\BaseHangerStatus;
use App\Models\SampleStatus\FirstProtoStatus;
use App\Models\SampleStatus\PrintEmbrSoffStatus;
use App\Models\SampleStatus\BlackSsFitStatus;
use App\Models\SampleStatus\TestSampleStatus;
use App\Models\SampleStatus\GssPpStatus;
use App\Models\SampleStatus\FfpStatus;

// Production Models
use App\Models\Productions\ProductionFileStatus;
use App\Models\Productions\GarmentProductionStatus;

// Bulk Hanger Models
use App\Models\BulkHanger\BulkHangerStatus;

class OrderSummaryController extends Controller
{
    public function index(ColumnPermission $perm)
    {
        $roleId = auth()->user()->roles()->first()?->id ?? 0;
        $columnPerm = $roleId ? $perm->mapForRole($roleId) : [];

        return view('order_summary.index', [
            'columnPerm' => $columnPerm,
            'config' => config('order_summary'),
        ]);
    }

    public function create()
    {
        $config = config('order_summary');
        // Column permissions: integrate your RBAC here. For now allow all.
        $columnPerm = collect($config['columns'])->mapWithKeys(function ($c) {
            return [$c['field'] => ['can_view' => true, 'can_edit' => ($c['editable'] ?? true)]];
        });

        return view('order_summary.create', [
            'config' => $config,
            'columnPerm' => $columnPerm,
        ]);
    }

    public function storeBulk(Request $request, FormulaEngine $engine)
    {
        // rows can come as JSON body or multipart form-data ("rows" as JSON string)
        $rowsRaw = $request->input('rows');
        $rows = is_string($rowsRaw) ? json_decode($rowsRaw, true) : $rowsRaw;

        if (!is_array($rows)) {
            return response()->json(['ok' => false, 'message' => 'Invalid rows payload'], 422);
        }

        $saved = [];
        foreach ($rows as $idx => $row) {
            if (!is_array($row)) continue;

            // Handle artwork image upload for this row
            $fileKey = "artwork_{$idx}";
            if ($request->hasFile($fileKey)) {
                $file = $request->file($fileKey);
                if ($file && $file->isValid()) {
                    $path = $file->store('order_summary/artwork', 'public');
                    $row['artwork'] = $path;
                }
            }

            $id = $row['id'] ?? null;
            $row = $engine->apply($row);

            if ($id) {
                $m = OrderMaster::find($id);
                if (!$m) continue;
                $m->fill($row);
                $m->last_update_date = now()->toDateString();
                $m->updated_by = auth()->id();
                $m->save();
                $saved[] = $m;
            } else {
                $m = new OrderMaster();
                $m->fill($row);
                $m->last_update_date = now()->toDateString();
                $m->created_by = auth()->id();
                $m->updated_by = auth()->id();
                $m->save();
                $saved[] = $m;
            }
        }

        return response()->json(['ok' => true, 'saved' => $saved]);
    }


    


    public function meta()
    {
        try {
            // Simple test first
            \Log::info('Meta endpoint called');
            
            // Test basic query first
            $testQuery = OrderMaster::query()->limit(1)->count();
            \Log::info('OrderMaster test query successful, count: ' . $testQuery);
            
            // Distinct values for select dropdowns (Core Modules)
            // Keep meta resilient if some columns are missing in DB.
            $safe = function ($col) {
                try {
                    \Log::info('Processing column: ' . $col);
                    $result = OrderMaster::query()->select($col)->whereNotNull($col)->distinct()->limit(500)->pluck($col);
                    \Log::info('Column ' . $col . ' result count: ' . $result->count());
                    return $result;
                } catch (\Throwable $e) {
                    \Log::error('Error processing column ' . $col . ': ' . $e->getMessage());
                    return collect([]);
                }
            };

            $response = [
                'buyers' => $safe('buyer'),
                'brands' => $safe('brand'),
                'styles' => $safe('style_number_name'),
                'items' => $safe('item'),
                'job_nos' => $safe('job_no'),
                'contract_nos' => $safe('commercial_contract_number'),

                'factories' => $safe('factory'),
                'departments' => $safe('department'),
                'classes' => $safe('class'),
                'order_types' => $safe('order_type'),
                'seasons' => $safe('season_quarter'),

                'shipment_modes' => $safe('shipment_mode'),
                'shipment_statuses' => $safe('shipment_status'),
                'price_statuses' => $safe('price_status'),

                'yarn_statuses' => $safe('yarn_status'),
                'fabric_statuses' => $safe('fabric_status'),
                'trims_statuses' => $safe('trims_status'),

                'garment_production_statuses' => $safe('garment_production_status'),
                'payment_statuses' => $safe('payment_rcvd_status'),
            ];
            
            \Log::info('Meta endpoint response prepared successfully');
            return response()->json($response);
            
        } catch (\Throwable $e) {
            \Log::error('Meta endpoint error: ' . $e->getMessage());
            \Log::error('Meta endpoint stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'error' => 'Failed to load meta data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get dropdown data from related models
     */
    public function getDropdownData()
    {
        try {
            $data = [];

            // Helper function to safely get model data
            $safeGet = function($modelClass, $label = '') {
                try {
                    if (!class_exists($modelClass)) {
                        \Log::warning("Model {$modelClass} does not exist");
                        return collect([]);
                    }
                    return $modelClass::where('is_active', true)->orderBy('name')->pluck('name', 'id');
                } catch (\Exception $e) {
                    \Log::warning("Failed to load {$label} data from {$modelClass}: " . $e->getMessage());
                    return collect([]);
                }
            };

            // System Models
            $data['factories'] = $safeGet(Factory::class, 'Factory');
            $data['buyers'] = $safeGet(Buyer::class, 'Buyer');
            $data['departments'] = $safeGet(Dept::class, 'Department');
            $data['brands'] = $safeGet(Brand::class, 'Brand');
            $data['classes'] = $safeGet(ClassModel::class, 'Class');

            // Style Models
            $data['order_types'] = $safeGet(OrderType::class, 'Order Type');
            $data['items'] = $safeGet(Item::class, 'Item');
            $data['seasons'] = $safeGet(Season::class, 'Season');

            // PO Details Models
            $data['colors'] = $safeGet(Color::class, 'Color');

            // Delay Summary Models
            $data['reprint_shipment_modes'] = $safeGet(ReprintShipmentMode::class, 'Reprint Shipment Mode');

            // Shipment Models
            $data['shipment_modes'] = $safeGet(ShipmentMode::class, 'Shipment Mode');
            $data['shipout_conditions'] = $safeGet(ShipoutCondition::class, 'Shipout Condition');
            $data['shipment_statuses'] = $safeGet(ShipmentStatus::class, 'Shipment Status');
            $data['payment_rcvd_statuses'] = $safeGet(PaymentRcvcStatus::class, 'Payment Status');

            // Styling Details Models
            $data['embellishments'] = $safeGet(Embellishment::class, 'Embellishment');
            $data['zippers'] = $safeGet(Zipper::class, 'Zipper');
            $data['buttons'] = $safeGet(Button::class, 'Button');
            $data['woven_trims'] = $safeGet(WovenTrim::class, 'Woven Trim');
            $data['import_items'] = $safeGet(ImportItem::class, 'Import Item');

            // Fabric Models
            $data['fabric_types'] = $safeGet(FabricType::class, 'Fabric Type');
            $data['compositions'] = $safeGet(Composition::class, 'Composition');
            $data['dye_types'] = $safeGet(DyeType::class, 'Dye Type');
            $data['fabric_finish_types'] = $safeGet(FabricFinishType::class, 'Fabric Finish Type');
            $data['aops'] = $safeGet(Aop::class, 'AOP');
            $data['wash_info_at_garmentings'] = $safeGet(WashInfoAtGarmenting::class, 'Wash Info');
            $data['sustainabilities'] = $safeGet(Sustainability::class, 'Sustainability');
            $data['fabric_statuses'] = $safeGet(FabricStatus::class, 'Fabric Status');

            // Yarn Models
            $data['gsms'] = $safeGet(Gsm::class, 'GSM');
            $data['yarn_mill_names'] = $safeGet(YarnMillName::class, 'Yarn Mill');
            $data['yarn_statuses'] = $safeGet(YarnStatus::class, 'Yarn Status');

            // Price And Purchase Models
            $data['price_statuses'] = $safeGet(PriceStatus::class, 'Price Status');
            $data['short_order_statuses'] = $safeGet(ShortOrderStatus::class, 'Short Order Status');

            // Trims Models
            $data['trim_statuses'] = $safeGet(TrimStatus::class, 'Trim Status');

            // Sample Status Models
            $data['base_hanger_statuses'] = $safeGet(BaseHangerStatus::class, 'Base Hanger Status');
            $data['first_proto_statuses'] = $safeGet(FirstProtoStatus::class, 'First Proto Status');
            $data['print_embr_soff_statuses'] = $safeGet(PrintEmbrSoffStatus::class, 'Print Embr Status');
            $data['black_ss_fit_statuses'] = $safeGet(BlackSsFitStatus::class, 'Black SS Fit Status');
            $data['test_sample_statuses'] = $safeGet(TestSampleStatus::class, 'Test Sample Status');
            $data['gss_pp_statuses'] = $safeGet(GssPpStatus::class, 'GSS PP Status');
            $data['ffp_statuses'] = $safeGet(FfpStatus::class, 'FFP Status');

            // Production Models
            $data['production_file_statuses'] = $safeGet(ProductionFileStatus::class, 'Production File Status');
            $data['garment_production_statuses'] = $safeGet(GarmentProductionStatus::class, 'Garment Production Status');

            // Bulk Hanger Models
            $data['bulk_hanger_statuses'] = $safeGet(BulkHangerStatus::class, 'Bulk Hanger Status');

            // User Models (Merchandiser roles) - Special handling
            try {
                // Get all active users for merchandiser fields
                $activeUsers = User::where('is_active', true)->orderBy('name')->get();
                
                if ($activeUsers->count() > 0) {
                    $userData = $activeUsers->pluck('name', 'id');
                    $data['marketing_merchandisers'] = $userData;
                    $data['production_merchandisers'] = $userData;
                    $data['buyer_merchandisers'] = $userData;
                } else {
                    // Fallback test data if no users exist
                    $testUsers = collect([
                        1 => 'John Doe (Marketing)',
                        2 => 'Jane Smith (Production)', 
                        3 => 'Mike Johnson (Buyer)',
                        4 => 'Sarah Wilson (Merchandiser)'
                    ]);
                    $data['marketing_merchandisers'] = $testUsers;
                    $data['production_merchandisers'] = $testUsers;
                    $data['buyer_merchandisers'] = $testUsers;
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to load user data: ' . $e->getMessage());
                $data['marketing_merchandisers'] = collect([]);
                $data['production_merchandisers'] = collect([]);
                $data['buyer_merchandisers'] = collect([]);
            }

            // Woven Fabric Mill Name (reuse YarnMillName)
            $data['woven_fabric_mill_names'] = $data['yarn_mill_names'];

            return response()->json($data);

        } catch (\Exception $e) {
            \Log::error('Order Summary Dropdown Data Error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load dropdown data'], 500);
        }
    }





    public function data(Request $request)
    {
        $q = OrderMaster::query();

        if ($request->filled('buyer')) $q->whereIn('buyer', (array)$request->input('buyer'));
        if ($request->filled('brand')) $q->whereIn('brand', (array)$request->input('brand'));
        if ($request->filled('style')) $q->whereIn('style_number_name', (array)$request->input('style'));
        if ($request->filled('item')) $q->whereIn('item', (array)$request->input('item'));
        if ($request->filled('job_no')) $q->whereIn('job_no', (array)$request->input('job_no'));
        if ($request->filled('contract_no')) $q->whereIn('commercial_contract_number', (array)$request->input('contract_no'));

        if ($request->filled('entry_from')) $q->whereDate('created_at', '>=', $request->entry_from);
        if ($request->filled('entry_to')) $q->whereDate('created_at', '<=', $request->entry_to);
        if ($request->filled('rfi_from')) $q->whereDate('po_wise_rfi_sd', '>=', $request->rfi_from);
        if ($request->filled('rfi_to')) $q->whereDate('po_wise_rfi_sd', '<=', $request->rfi_to);

        $perPage = (int)$request->input('per_page', 20);
        $perPage = max(1, min($perPage, 200));

        $rows = $q->orderByDesc('id')->limit($perPage)->get();
        
        return response()->json(['data' => $rows])->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    public function bulkSave(OrderMasterBulkSaveRequest $request, FormulaEngine $engine)
    {
        $rows = $request->validated()['rows'];

        $saved = [];
        foreach ($rows as $row) {
            $id = $row['id'] ?? null;
            
            // Remove system-managed fields from input
            unset($row['last_update_date']);
            unset($row['updated_at']);
            unset($row['created_at']);
            
            $row = $engine->apply($row);

            if ($id) {
                $m = OrderMaster::find($id);
                if (!$m) continue;
                $m->fill($row);
                $m->last_update_date = now()->format('Y-m-d');
                $m->updated_by = auth()->id();
                $m->save();
                $saved[] = $m->fresh();
            } else {
                $m = new OrderMaster();
                $m->fill($row);
                $m->last_update_date = now()->format('Y-m-d');
                $m->created_by = auth()->id();
                $m->updated_by = auth()->id();
                $m->save();
                $saved[] = $m->fresh();
            }
        }

        return response()->json(['ok' => true, 'saved' => $saved]);
    }

    public function duplicateRow(OrderMaster $order, FormulaEngine $engine)
    {
        $data = $order->toArray();
        unset($data['id']);

        $data['serial_no'] = ($order->serial_no ? $order->serial_no . '-COPY' : null);
        $data = $engine->apply($data);

        $m = new OrderMaster();
        $m->fill($data);
        $m->last_update_date = now()->toDateString();
        $m->created_by = auth()->id();
        $m->updated_by = auth()->id();
        $m->save();

        return response()->json(['ok' => true, 'row' => $m]);
    }

    public function uploadArtwork(Request $request, OrderMaster $order)
    {
        $request->validate([
            'artwork' => ['required','file','mimes:jpg,jpeg,png,webp','max:4096']
        ]);

        $path = $request->file('artwork')->store('order-artwork', 'public');
        $order->artwork = $path;
        $order->updated_by = auth()->id();
        $order->last_update_date = now()->toDateString();
        $order->save();

        return response()->json([
            'ok' => true,
            'path' => $path,
            'url' => Storage::disk('public')->url($path),
        ]);
    }

    /**
     * Bulk copy selected rows
     */
    public function bulkCopy(Request $request, FormulaEngine $engine)
    {
        try {
            $request->validate([
                'ids' => ['required', 'array'],
                'ids.*' => ['required', 'integer', 'exists:order_master,id']
            ]);

            $copied = [];
            
            foreach ($request->ids as $id) {
                $original = OrderMaster::find($id);
                if (!$original) continue;

                $data = $original->toArray();
                
                // Remove system fields
                unset($data['id'], $data['created_at'], $data['updated_at']);
                
                // Apply formulas
                $data = $engine->apply($data);
                
                $newRecord = new OrderMaster();
                $newRecord->fill($data);
                $newRecord->last_update_date = now()->toDateString();
                $newRecord->created_by = auth()->id();
                $newRecord->updated_by = auth()->id();
                $newRecord->save();
                
                $copied[] = $newRecord;
            }

            return response()->json([
                'ok' => true,
                'copied' => $copied,
                'count' => count($copied)
            ]);
        } catch (\Exception $e) {
            \Log::error('Order Summary Bulk Copy Error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'ok' => false,
                'error' => 'Copy failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete selected rows
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['required', 'integer', 'exists:order_master,id']
        ]);

        $deleted = [];
        
        foreach ($request->ids as $id) {
            $record = OrderMaster::find($id);
            if ($record) {
                $deleted[] = $id;
                $record->delete();
            }
        }

        return response()->json([
            'ok' => true,
            'deleted' => $deleted,
            'count' => count($deleted)
        ]);
    }
}
