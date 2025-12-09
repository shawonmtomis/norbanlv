<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\System\Supplier;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SupplierController extends Controller
{
    /**
     * Display a listing of the suppliers with filtering and statistics.
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by supplier type
        if ($request->filled('supplier_type')) {
            $query->byType($request->supplier_type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        // Filter by rating
        if ($request->filled('min_rating')) {
            $query->where('rating', '>=', $request->min_rating);
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $suppliers = $query->paginate($perPage);

        // Statistics
        $statistics = Supplier::getStatistics();
        $typeWiseStats = Supplier::getTypeWiseStatistics();

        // For AJAX requests (filtering)
        if ($request->ajax()) {
            return response()->json([
                'html' => view('system.suppliers.partials.table', compact('suppliers'))->render(),
                'pagination' => $suppliers->links()->render(),
            ]);
        }

        return view('system.suppliers.index', compact('suppliers', 'statistics', 'typeWiseStats'));
    }

    /**
     * Show the form for creating a new supplier.
     */
    public function create()
    {
        return view('system.suppliers.create');
    }

    /**
     * Store a newly created supplier in storage.
     */
    public function store(StoreSupplierRequest $request)
    {
        $validatedData = $request->validated();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('suppliers/logos', 'public');
            $validatedData['logo'] = $logoPath;
        }

        // Handle document uploads
        if ($request->hasFile('documents')) {
            $documentPaths = [];
            foreach ($request->file('documents') as $file) {
                $path = $file->store('suppliers/documents', 'public');
                $documentPaths[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getClientMimeType(),
                ];
            }
            $validatedData['documents'] = $documentPaths;
        }

        // Set default country if not provided
        if (empty($validatedData['country'])) {
            $validatedData['country'] = 'Bangladesh';
        }

        $supplier = Supplier::create($validatedData);

        return redirect()->route('system.suppliers.index')
            ->with('success', 'Supplier created successfully. Supplier Code: ' . $supplier->supplier_code);
    }

    /**
     * Display the specified supplier with statistics.
     */
    public function show(Supplier $supplier)
    {
        // Load relationships if they exist
        // $supplier->load(['orders', 'items']);

        return view('system.suppliers.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified supplier.
     */
    public function edit(Supplier $supplier)
    {
        return view('system.suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified supplier in storage.
     */
    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $validatedData = $request->validated();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($supplier->logo && Storage::disk('public')->exists($supplier->logo)) {
                Storage::disk('public')->delete($supplier->logo);
            }
            
            $logoPath = $request->file('logo')->store('suppliers/logos', 'public');
            $validatedData['logo'] = $logoPath;
        }

        // Handle document uploads
        if ($request->hasFile('documents')) {
            $existingDocuments = $supplier->documents ?? [];
            
            foreach ($request->file('documents') as $file) {
                $path = $file->store('suppliers/documents', 'public');
                $existingDocuments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getClientMimeType(),
                ];
            }
            $validatedData['documents'] = $existingDocuments;
        }

        $supplier->update($validatedData);

        return redirect()->route('system.suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    /**
     * Remove the specified supplier from storage (soft delete).
     */
    public function destroy(Supplier $supplier)
    {
        // Check if supplier has related records
        // if ($supplier->orders()->count() > 0) {
        //     return redirect()->back()
        //         ->with('error', 'Cannot delete supplier with existing orders.');
        // }

        $supplier->delete();

        return redirect()->route('system.suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }

    /**
     * Restore a soft-deleted supplier.
     */
    public function restore($id)
    {
        $supplier = Supplier::withTrashed()->findOrFail($id);
        $supplier->restore();

        return redirect()->route('system.suppliers.index')
            ->with('success', 'Supplier restored successfully.');
    }

    /**
     * Force delete a supplier permanently.
     */
    public function forceDelete($id)
    {
        $supplier = Supplier::withTrashed()->findOrFail($id);
        
        // Delete associated files
        if ($supplier->logo && Storage::disk('public')->exists($supplier->logo)) {
            Storage::disk('public')->delete($supplier->logo);
        }

        if ($supplier->documents) {
            foreach ($supplier->documents as $document) {
                if (isset($document['path']) && Storage::disk('public')->exists($document['path'])) {
                    Storage::disk('public')->delete($document['path']);
                }
            }
        }

        $supplier->forceDelete();

        return redirect()->route('system.suppliers.index')
            ->with('success', 'Supplier permanently deleted.');
    }

    /**
     * Update supplier rating.
     */
    public function updateRating(Request $request, Supplier $supplier)
    {
        $request->validate([
            'rating' => 'required|numeric|min:0|max:5'
        ]);

        $supplier->updateRating($request->rating);

        return response()->json([
            'success' => true,
            'message' => 'Rating updated successfully.',
            'formatted_rating' => $supplier->formatted_rating
        ]);
    }

    /**
     * Get suppliers for API/AJAX calls.
     */
    public function api(Request $request)
    {
        $query = Supplier::active();

        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $suppliers = $query->select('id', 'supplier_code', 'name', 'supplier_type', 'city')
                          ->limit(50)
                          ->get();

        return response()->json($suppliers);
    }

    /**
     * Export suppliers data.
     */
    public function export(Request $request)
    {
        // This would be implemented with Excel export functionality
        // For now, returning CSV data
        
        $query = Supplier::query();
        
        if ($request->filled('type')) {
            $query->byType($request->type);
        }
        
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $suppliers = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="suppliers.csv"',
        ];

        $callback = function() use ($suppliers) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Supplier Code', 'Name', 'Type', 'Contact Person', 'Email', 
                'Phone', 'City', 'Status', 'Rating', 'Total Orders', 'Total Value'
            ]);

            // CSV Data
            foreach ($suppliers as $supplier) {
                fputcsv($file, [
                    $supplier->supplier_code,
                    $supplier->name,
                    $supplier->supplier_type,
                    $supplier->contact_person,
                    $supplier->email,
                    $supplier->phone,
                    $supplier->city,
                    $supplier->status,
                    $supplier->rating,
                    $supplier->total_orders,
                    $supplier->total_value,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get supplier statistics report.
     */
    public function statisticsReport(Request $request)
    {
        $statistics = Supplier::getStatistics();
        $typeWiseStats = Supplier::getTypeWiseStatistics();
        
        // Apply filters if provided
        $query = collect();
        
        // Filter parameters
        $orderDateFilter = $request->get('order_date');
        $buyerFilter = $request->get('buyer');
        $brandFilter = $request->get('brand');
        $styleNoFilter = $request->get('style_no');
        $categoryFilter = $request->get('category');
        $supplierFilter = $request->get('supplier_id');
        
        // Enhanced item wise statistics with proper units and module integration
        $itemWiseStats = $this->getItemWiseStatistics($categoryFilter, $supplierFilter, $request->get('item_type'), $request->get('value_range'));
        
        // Order summary data with filtering
        $orderSummary = $this->getOrderSummary($orderDateFilter, $buyerFilter, $brandFilter, $styleNoFilter, $categoryFilter, $supplierFilter);
        
        // Get Buyer, Brand, Style data for integration
        $buyers = $this->getBuyersFromKnitWoven();
        $brands = $this->getBrandsFromKnitWoven(); 
        $styles = $this->getStylesFromKnitWoven();
        $suppliers = Supplier::select('id', 'name', 'supplier_code')->orderBy('name')->get();

        if ($request->ajax()) {
            return response()->json([
                'statistics' => $statistics,
                'typeWiseStats' => $typeWiseStats,
                'itemWiseStats' => $itemWiseStats,
                'orderSummary' => $orderSummary,
                'buyers' => $buyers,
                'brands' => $brands,
                'styles' => $styles,
                'suppliers' => $suppliers,
            ]);
        }

        return view('system.suppliers.statistics', compact(
            'statistics', 
            'typeWiseStats', 
            'itemWiseStats', 
            'orderSummary',
            'buyers', 
            'brands', 
            'styles',
            'suppliers'
        ));
    }
    
    /**
     * Get item-wise statistics with proper units
     */
    private function getItemWiseStatistics($categoryFilter = null, $supplierFilter = null, $itemTypeFilter = null, $valueRangeFilter = null)
    {
        $itemStats = collect([
            // Yarn - measured in Kg
            [
                'item_type' => 'Yarn',
                'qty' => 1500, // Kg
                'value' => 75000, // USD
                'unit' => 'Kg',
                'category' => 'Knit',
                'supplier_count' => 8,
                'avg_unit_price' => 50.00, // per Kg
            ],
            // Fabric - measured in Yds  
            [
                'item_type' => 'Fabric',
                'qty' => 25000, // Yds (Woven)
                'value' => 120000, // USD
                'unit' => 'Yds',
                'category' => 'Woven',
                'supplier_count' => 12,
                'avg_unit_price' => 4.80, // per Yd
            ],
            // Accessories - measured in Pcs
            [
                'item_type' => 'Button',
                'qty' => 50000, // Pcs
                'value' => 25000, // USD
                'unit' => 'Pcs',
                'category' => 'Accessories',
                'supplier_count' => 6,
                'avg_unit_price' => 0.50, // per Pc
            ],
            [
                'item_type' => 'Zipper',
                'qty' => 20000, // Pcs
                'value' => 30000, // USD
                'unit' => 'Pcs',
                'category' => 'Accessories',
                'supplier_count' => 4,
                'avg_unit_price' => 1.50, // per Pc
            ],
            [
                'item_type' => 'Trim',
                'qty' => 15000, // Pcs
                'value' => 18000, // USD
                'unit' => 'Pcs',
                'category' => 'Accessories', 
                'supplier_count' => 5,
                'avg_unit_price' => 1.20, // per Pc
            ],
            [
                'item_type' => 'Label',
                'qty' => 35000, // Pcs
                'value' => 14000, // USD
                'unit' => 'Pcs',
                'category' => 'Accessories',
                'supplier_count' => 3,
                'avg_unit_price' => 0.40, // per Pc
            ]
        ]);
        
        // Apply filters
        if ($categoryFilter) {
            $itemStats = $itemStats->where('category', $categoryFilter);
        }
        
        if ($itemTypeFilter) {
            $itemStats = $itemStats->where('item_type', $itemTypeFilter);
        }
        
        // Handle unit type filter
        $unitTypeFilter = request('unit_type');
        if ($unitTypeFilter) {
            $itemStats = $itemStats->where('unit', $unitTypeFilter);
        }
        
        // Handle category filter
        $categoryFilterParam = request('category_filter');
        if ($categoryFilterParam) {
            $itemStats = $itemStats->where('category', $categoryFilterParam);
        }
        
        if ($valueRangeFilter) {
            switch ($valueRangeFilter) {
                case '0-1000':
                    $itemStats = $itemStats->whereBetween('value', [0, 1000]);
                    break;
                case '1001-5000':
                    $itemStats = $itemStats->whereBetween('value', [1001, 5000]);
                    break;
                case '5001-10000':
                    $itemStats = $itemStats->whereBetween('value', [5001, 10000]);
                    break;
                case '10000+':
                    $itemStats = $itemStats->where('value', '>', 10000);
                    break;
            }
        }
        
        return $itemStats;
    }
    
    /**
     * Get buyers from knit-woven module
     */
    private function getBuyersFromKnitWoven()
    {
        // This will integrate with knit-woven requisitions module
        return collect([
            ['id' => 1, 'name' => 'H&M', 'code' => 'HM001', 'country' => 'Sweden'],
            ['id' => 2, 'name' => 'Zara', 'code' => 'ZRA001', 'country' => 'Spain'],
            ['id' => 3, 'name' => 'Uniqlo', 'code' => 'UNI001', 'country' => 'Japan'],
            ['id' => 4, 'name' => 'Gap', 'code' => 'GAP001', 'country' => 'USA'],
            ['id' => 5, 'name' => 'Next', 'code' => 'NXT001', 'country' => 'UK'],
        ]);
    }
    
    /**
     * Get brands from knit-woven module  
     */
    private function getBrandsFromKnitWoven()
    {
        return collect([
            ['id' => 1, 'name' => 'H&M Conscious', 'buyer_id' => 1],
            ['id' => 2, 'name' => 'Zara Home', 'buyer_id' => 2],
            ['id' => 3, 'name' => 'Uniqlo Heattech', 'buyer_id' => 3],
            ['id' => 4, 'name' => 'Gap Kids', 'buyer_id' => 4],
            ['id' => 5, 'name' => 'Next Signature', 'buyer_id' => 5],
        ]);
    }
    
    /**
     * Get styles from knit-woven module
     */
    private function getStylesFromKnitWoven()
    {
        return collect([
            ['id' => 1, 'name' => 'T-Shirt Basic', 'style_no' => 'TS001', 'buyer_id' => 1, 'brand_id' => 1],
            ['id' => 2, 'name' => 'Polo Shirt', 'style_no' => 'PS001', 'buyer_id' => 2, 'brand_id' => 2],
            ['id' => 3, 'name' => 'Sweatshirt', 'style_no' => 'SW001', 'buyer_id' => 3, 'brand_id' => 3],
            ['id' => 4, 'name' => 'Jeans Regular', 'style_no' => 'JR001', 'buyer_id' => 4, 'brand_id' => 4],
            ['id' => 5, 'name' => 'Dress Casual', 'style_no' => 'DC001', 'buyer_id' => 5, 'brand_id' => 5],
            ['id' => 6, 'name' => 'Care Label Style', 'style_no' => 'ABCW850S26', 'buyer_id' => 1, 'brand_id' => 1],
        ]);
    }
    
    /**
     * Get order summary with filters
     */
    private function getOrderSummary($orderDateFilter = null, $buyerFilter = null, $brandFilter = null, $styleNoFilter = null, $categoryFilter = null, $supplierFilter = null)
    {
        $orders = collect([
            [
                'sl_no' => 1,
                'order_date' => '2025-09-30',
                'buyer' => 'Next',
                'brand' => 'Next Man',
                'style_no' => 'ABCW850S26',
                'category' => 'Accessories',
                'item' => 'Care Label',
                'supplier' => 'New HRS',
                'quantity' => 2987,
                'unit_price' => 10.000,
                'total_value' => 29870.00,
                'unit' => 'Pcs'
            ],
            [
                'sl_no' => 2,
                'order_date' => '2025-09-30',
                'buyer' => 'Next',
                'brand' => 'Next Man',
                'style_no' => 'ABCW850S26',
                'category' => 'Knit',
                'item' => 'Cotton Yarn',
                'supplier' => 'New Horizon Textiles',
                'quantity' => 2987.0,
                'unit_price' => 2.50,
                'total_value' => 7467.50,
                'unit' => 'Kg'
            ],
            [
                'sl_no' => 3,
                'order_date' => '2025-09-30',
                'buyer' => 'Next',
                'brand' => 'Next Man', 
                'style_no' => 'ABCW850S26',
                'category' => 'Woven',
                'item' => 'Cotton Fabric',
                'supplier' => 'Epylion',
                'quantity' => 2987.0,
                'unit_price' => 2.50,
                'total_value' => 7467.50,
                'unit' => 'Yds'
            ],
            [
                'sl_no' => 4,
                'order_date' => '2025-09-30',
                'buyer' => 'H&M',
                'brand' => 'H&M Conscious',
                'style_no' => 'TS001',
                'category' => 'Knit',
                'item' => 'Organic Cotton Yarn',
                'supplier' => 'New Horizon Textiles',
                'quantity' => 1500.0,
                'unit_price' => 3.20,
                'total_value' => 4800.00,
                'unit' => 'Kg'
            ],
            [
                'sl_no' => 5,
                'order_date' => '2025-09-30',
                'buyer' => 'Zara',
                'brand' => 'Zara Home',
                'style_no' => 'PS001',
                'category' => 'Accessories',
                'item' => 'Metal Button',
                'supplier' => 'New HRS',
                'quantity' => 5000,
                'unit_price' => 0.75,
                'total_value' => 3750.00,
                'unit' => 'Pcs'
            ]
        ]);
        
        // Apply filters
        if ($orderDateFilter) {
            $orders = $orders->where('order_date', $orderDateFilter);
        }
        
        if ($buyerFilter) {
            $orders = $orders->where('buyer', $buyerFilter);
        }
        
        if ($brandFilter) {
            $orders = $orders->where('brand', $brandFilter);
        }
        
        if ($styleNoFilter) {
            $orders = $orders->where('style_no', $styleNoFilter);
        }
        
        if ($categoryFilter) {
            $orders = $orders->where('category', $categoryFilter);
        }
        
        if ($supplierFilter) {
            $supplierName = match($supplierFilter) {
                'new_hrs' => 'New HRS',
                'new_horizon' => 'New Horizon Textiles', 
                'epylion' => 'Epylion',
                default => $supplierFilter
            };
            $orders = $orders->where('supplier', $supplierName);
        }
        
        return $orders;
    }
}