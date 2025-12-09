<?php
namespace App\Http\Controllers;

use App\Models\AccessoriesRequisition;
use Illuminate\Http\Request;
use App\Models\System\Factory;
use App\Models\Buyer;
use App\Models\Brand;
use App\Models\Style\Season;
use App\Models\Dept;
use App\Models\Accessories\AccessoriesItem;
use App\Models\Accessories\AccessoriesName;
use App\Models\System\Supplier;
use App\Models\Accessories\AccessoriesUnit;
use App\Http\Requests\StoreAccessoriesRequisitionRequest;
use App\Http\Requests\UpdateAccessoriesRequisitionRequest;

class AccessoriesRequisitionController extends Controller
{
    public function index(Request $request)
    {
        // Query for Knit requisitions
        $query = AccessoriesRequisition::with(['factory', 'buyer', 'brand', 'season', 'accessoriesItem', 'accessoriesName', 'supplier', 'unit']);
        if ($request->filled('factory_id')) {
            $v = $request->input('factory_id');
            if (is_array($v)) {
                $query->whereIn('factory_id', $v);
            } else {
                $query->where('factory_id', $v);
            }
        }
        if ($request->filled('buyer_id')) {
            $v = $request->input('buyer_id');
            if (is_array($v)) {
                $query->whereIn('buyer_id', $v);
            } else {
                $query->where('buyer_id', $v);
            }
        }
        if ($request->filled('brand_id')) {
            $v = $request->input('brand_id');
            if (is_array($v)) {
                $query->whereIn('brand_id', $v);
            } else {
                $query->where('brand_id', $v);
            }
        }
        if ($request->filled('style')) {
            $v = $request->input('style');
            if (is_array($v)) {
                $query->whereIn('style', $v);
            } else {
                $query->where('style', 'like', '%' . $v . '%');
            }
        }
        if ($request->filled('delivery_date_from')) {
            $query->whereDate('delivery_date', '>=', $request->delivery_date_from);
        }
        if ($request->filled('delivery_date_to')) {
            $query->whereDate('delivery_date', '<=', $request->delivery_date_to);
        }
        if ($request->filled('order_booking_date_from')) {
            $query->whereDate('order_booking_date', '>=', $request->order_booking_date_from);
        }
        if ($request->filled('order_booking_date_to')) {
            $query->whereDate('order_booking_date', '<=', $request->order_booking_date_to);
        }
        if ($request->filled('accessories_item')) {
            $query->whereIn('accessories_item', $request->accessories_item);
        }
        if ($request->filled('supplier_id')) {
            $query->whereIn('supplier_id', $request->supplier_id);
        }

        $perPage = $request->input('per_page', 50);
        $requisitions = $query->orderByDesc('id')->paginate($perPage);

        // Summary cards - calculate from paginated items to match visible table
        $items = collect($requisitions->items());
        $totalStyles = $items->unique('style')->count();
        $totalOrderQty = $items->sum('order_qty');
        $totalOrderQtyWithPercentage = $items->sum('order_qty_with_percentage');
        $totalGarmentFOBPrice = $items->sum('garment_fob_price');
        $totalGarmentValue = $items->sum('total_garment_value');
        $totalCostPerPcs = $items->sum('cost_per_pcs');
        $totalAccValue = $items->sum('acc_value');

        // Dropdowns for filters
        $factories = Factory::orderBy('name')->get();
        $seasons = Season::orderBy('name')->get();
        $buyers = Buyer::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $depts = Dept::orderBy('name')->get();
        $accessoriesItems = AccessoriesItem::orderBy('name')->get();
        $accessoriesNames = AccessoriesName::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $units = AccessoriesUnit::orderBy('name')->get();

        // Get distinct styles for filter dropdown
        $stylesList = AccessoriesRequisition::distinct()->pluck('style')->filter()->values()->toArray();


        return view('apps.accessories-requisition.index', compact(
            'requisitions',
            'buyers',
            'brands',
            'factories',
            'seasons',
            'accessoriesItems',
            'accessoriesNames',
            'suppliers',
            'units',
            'stylesList',
            'totalStyles',
            'totalOrderQty',
            'totalOrderQtyWithPercentage',
            'totalGarmentFOBPrice',
            'totalGarmentValue',
            'totalCostPerPcs',
            'totalAccValue',
            'perPage'
        ));
    }

    public function create()
    {
        $factories = Factory::orderBy('name')->get();
        $buyers = Buyer::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $depts = Dept::orderBy('name')->get();
        $seasons = Season::orderBy('name')->get();
        $accessoriesItems = AccessoriesItem::orderBy('name')->get();
        $accessoriesNames = AccessoriesName::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $units = AccessoriesUnit::orderBy('name')->get();
        return view('apps.accessories-requisition.create', compact(
            'factories',
            'buyers',
            'brands',
            'depts',
            'seasons',
            'accessoriesItems',
            'accessoriesNames',
            'suppliers',
            'units'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rows' => 'required|array|min:1',
            'rows.*.factory_id' => 'required|integer',
            'rows.*.buyer_id' => 'required|integer',
            'rows.*.brand_id' => 'required|integer',
            'rows.*.season_id' => 'required|integer',
            'rows.*.style' => 'required|string',
            'rows.*.job_no' => 'required|string',
            'rows.*.fabrication' => 'nullable|string',
            'rows.*.order_booking_date' => 'required|date',
            'rows.*.delivery_date' => 'required|date',
            'rows.*.image' => 'nullable|image',
            'rows.*.ticket_qty' => 'nullable|numeric',
            'rows.*.pac' => 'nullable|numeric',
            'rows.*.order_qty' => 'nullable|numeric',
            'rows.*.extra_purchase_percentage' => 'nullable|numeric',
            'rows.*.order_qty_with_percentage' => 'nullable|numeric',
            'rows.*.garment_fob_price' => 'nullable|numeric',
            'rows.*.total_garment_value' => 'nullable|numeric',
            'rows.*.accessories_item' => 'required|integer',
            'rows.*.accessories_name_id' => 'required|integer',
            'rows.*.supplier_id' => 'required|integer',
            'rows.*.buyer_nominated' => 'nullable|string',
            'rows.*.cost_per_pcs' => 'nullable|numeric',
            'rows.*.cost_per_dzn' => 'nullable|numeric',
            'rows.*.acc_value' => 'nullable|numeric',
            'rows.*.accessories_cost_percentage' => 'nullable|numeric',
            'rows.*.accessories_rate' => 'nullable|numeric',
            'rows.*.unit_id' => 'required|integer',
            'rows.*.remarks' => 'nullable|string',
        ]);

        $createdCount = 0;
        foreach ($request->rows as $row) {
            // Handle file upload if present
            if (isset($row['image']) && $row['image']) {
                $imagePath = $row['image']->store('accessories-requisitions', 'public');
                $row['image'] = $imagePath;
            }

            AccessoriesRequisition::create($row);
            $createdCount++;
        }

        return redirect()->route('accessoriesrequisition.requisitions.index')
            ->with('success', "{$createdCount} Accessories Requisition(s) created successfully.");
    }

    public function edit($id)
    {
        $requisition = AccessoriesRequisition::findOrFail($id);
        $factories = Factory::orderBy('name')->get();
        $buyers = Buyer::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $depts = Dept::orderBy('name')->get();
        $seasons = Season::orderBy('name')->get();
        $accessoriesItems = AccessoriesItem::orderBy('name')->get();
        $accessoriesNames = AccessoriesName::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $units = AccessoriesUnit::orderBy('name')->get();
        return view('apps.accessories-requisition.edit', compact(
            'requisition',
            'factories',
            'buyers',
            'brands',
            'depts',
            'seasons',
            'accessoriesItems',
            'accessoriesNames',
            'suppliers',
            'units'
        ));
    }

    public function update(UpdateAccessoriesRequisitionRequest $request, $id)
    {
        $requisition = AccessoriesRequisition::findOrFail($id);
        $data = $request->validated();
        $requisition->update($data);
        return redirect()->route('accessoriesrequisition.requisitions.index')->with('success', 'Accessories Requisition updated successfully.');
    }

    public function destroy($id)
    {
        $requisition = AccessoriesRequisition::findOrFail($id);
        $requisition->delete();
        return redirect()->route('accessoriesrequisition.requisitions.index')->with('success', 'Accessories Requisition deleted successfully.');
    }

    public function bulk(Request $request)
    {
        // Handle DELETE requests (bulk delete)
        if ($request->isMethod('delete') || $request->has('selected')) {
            $selectedIds = $request->selected ?? [];

            if (empty($selectedIds)) {
                return redirect()->back()->with('error', 'No records selected for deletion.');
            }

            try {
                $deleted = AccessoriesRequisition::whereIn('id', $selectedIds)->delete();
                return redirect()->back()->with('success', "Successfully deleted {$deleted} record(s).");
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to delete records: ' . $e->getMessage());
            }
        }

        // Handle UPDATE requests (bulk update)
        if ($request->has('rows')) {
            $rows = $request->rows;
            $updatedCount = 0;
            $errors = [];

            foreach ($rows as $id => $rowData) {
                try {
                    $updateData = array_filter([
                        'factory_id' => is_numeric($rowData['factory_id'] ?? null) ? (int)$rowData['factory_id'] : null,
                        'buyer_id' => is_numeric($rowData['buyer_id'] ?? null) ? (int)$rowData['buyer_id'] : null,
                        'brand_id' => is_numeric($rowData['brand_id'] ?? null) ? (int)$rowData['brand_id'] : null,
                        'season_id' => is_numeric($rowData['season_id'] ?? null) ? (int)$rowData['season_id'] : null,
                        'style' => $rowData['style'] ?? null,
                        'job_no' => $rowData['job_no'] ?? null,
                        'fabrication' => is_numeric($rowData['fabrication'] ?? null) ? (float)$rowData['fabrication'] : null,
                        'order_booking_date' => $rowData['order_booking_date'] ?? null,
                        'delivery_date' => $rowData['delivery_date'] ?? null,
                        'ticket_qty' => is_numeric($rowData['ticket_qty'] ?? null) ? (float)$rowData['ticket_qty'] : null,
                        'pac' => is_numeric($rowData['pac'] ?? null) ? (float)$rowData['pac'] : null,
                        'order_qty' => is_numeric($rowData['order_qty'] ?? null) ? (int)$rowData['order_qty'] : null,
                        'extra_purchase_percentage' => is_numeric($rowData['extra_purchase_percentage'] ?? null) ? (float)$rowData['extra_purchase_percentage'] : null,
                        'order_qty_with_percentage' => is_numeric($rowData['order_qty_with_percentage'] ?? null) ? (float)$rowData['order_qty_with_percentage'] : null,
                        'garment_fob_price' => is_numeric($rowData['garment_fob_price'] ?? null) ? (float)$rowData['garment_fob_price'] : null,
                        'total_garment_value' => is_numeric($rowData['total_garment_value'] ?? null) ? (float)$rowData['total_garment_value'] : null,
                        'accessories_item' => is_numeric($rowData['accessories_item'] ?? null) ? (int)$rowData['accessories_item'] : null,
                        'accessories_name_id' => is_numeric($rowData['accessories_name_id'] ?? null) ? (int)$rowData['accessories_name_id'] : null,
                        'supplier_id' => is_numeric($rowData['supplier_id'] ?? null) ? (int)$rowData['supplier_id'] : null,
                        'buyer_nominated' => $rowData['buyer_nominated'] ?? null,
                        'cost_per_pcs' => is_numeric($rowData['cost_per_pcs'] ?? null) ? (float)$rowData['cost_per_pcs'] : null,
                        'cost_per_dzn' => is_numeric($rowData['cost_per_dzn'] ?? null) ? (float)$rowData['cost_per_dzn'] : null,
                        'acc_value' => is_numeric($rowData['acc_value'] ?? null) ? (float)$rowData['acc_value'] : null,
                        'acc_cost_percentage' => is_numeric($rowData['acc_cost_percentage'] ?? null) ? (float)$rowData['acc_cost_percentage'] : null,
                        'accessories_rate' => is_numeric($rowData['accessories_rate'] ?? null) ? (float)$rowData['accessories_rate'] : null,
                        'unit_id' => is_numeric($rowData['unit_id'] ?? null) ? (int)$rowData['unit_id'] : null,
                        'remarks' => $rowData['remarks'] ?? null,
                    ]);

                    if (!empty($updateData)) {
                        AccessoriesRequisition::where('id', $id)->update($updateData);
                        $updatedCount++;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Record ID {$id}: " . $e->getMessage();
                }
            }

            if (!empty($errors)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Some records failed to update: ' . implode('; ', $errors)
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => "Successfully updated {$updatedCount} record(s)."
            ]);
        }

        // Legacy bulk update method (single value for all selected records)
        $request->validate([
            'selected_ids' => 'required|json',
            'accessories_item_id' => 'nullable|exists:accessories_items,id',
            'accessories_name_id' => 'nullable|exists:accessories_names,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'buyer_nominated' => 'nullable|in:Yes,No',
            'cost_per_pcs' => 'nullable|numeric|min:0',
            'cost_per_dzn' => 'nullable|numeric|min:0',
            'accessories_rate' => 'nullable|numeric|min:0',
            'unit_id' => 'nullable|exists:accessories_units,id',
            'remarks' => 'nullable|string|max:1000'
        ]);

        $selectedIds = json_decode($request->selected_ids, true);
        $updateData = array_filter($request->only([
            'accessories_item_id',
            'accessories_name_id',
            'supplier_id',
            'buyer_nominated',
            'cost_per_pcs',
            'cost_per_dzn',
            'accessories_rate',
            'unit_id',
            'remarks'
        ]));

        if (empty($updateData)) {
            return response()->json([
                'success' => false,
                'message' => 'No fields selected for update.'
            ]);
        }

        try {
            $updated = AccessoriesRequisition::whereIn('id', $selectedIds)->update($updateData);

            return response()->json([
                'success' => true,
                'message' => "Successfully updated {$updated} record(s)."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update records: ' . $e->getMessage()
            ]);
        }
    }
}
