<?php

namespace App\Http\Controllers\Assets;

use App\Http\Controllers\Controller;
use App\Http\Requests\Assets\AssetRequest;
use App\Models\Assets\Asset;
use App\Models\Assets\AssetStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * AssetController
 *
 * Provides CRUD actions for managing assets. Supports filtering the index
 * view by status, department, factory, type, vendor and warranty window.
 * When creating or updating an asset the controller will auto‑generate a
 * tag if none is provided and compute the warranty_end date. File uploads
 * (invoice PDF and photo image) are stored in the asset's directory and
 * tracked via the meta attribute.
 */
class AssetController extends Controller
{
    /**
     * Display a listing of the assets with optional filters.
     */
    public function index(Request $request)
    {
        $assetsQuery = Asset::with(['status','type','vendor','department','factory']);

        // Apply filters
        if ($request->filled('status_id')) {
            $assetsQuery->where('asset_status_id', $request->input('status_id'));
        }
        if ($request->filled('department_id')) {
            $assetsQuery->where('department_id', $request->input('department_id'));
        }
        if ($request->filled('factory_id')) {
            $assetsQuery->where('factory_id', $request->input('factory_id'));
        }
        if ($request->filled('asset_type_id')) {
            $assetsQuery->where('asset_type_id', $request->input('asset_type_id'));
        }
        if ($request->filled('vendor_id')) {
            $assetsQuery->where('vendor_id', $request->input('vendor_id'));
        }
        if ($request->filled('warranty')) {
            $days = (int) $request->input('warranty');
            if (in_array($days, [30, 60, 90])) {
                $assetsQuery->whereBetween('warranty_end', [now(), now()->addDays($days)]);
            }
        }
        $assets = $assetsQuery->latest()->paginate(20);

        // Lookup tables for filters
        $statuses    = AssetStatus::where('visible', true)->orderBy('label')->get();
        $departments = \App\Models\System\Department::orderBy('name')->get();
        $factories   = \App\Models\System\Factory::orderBy('name')->get();
        $locations   = \App\Models\System\Location::orderBy('name')->get();
        $types       = \App\Models\AssetType::orderBy('name')->get();
        $vendors     = \App\Models\Vendor::orderBy('name')->get();

        return view('assets.index', compact('assets','statuses','departments','factories','locations','types','vendors'));
    }

    /**
     * Show the form for creating a new asset.
     */
    public function create()
    {
        $statuses    = AssetStatus::where('visible', true)->orderBy('label')->get();
        $departments = \App\Models\System\Department::orderBy('name')->get();
        $factories   = \App\Models\System\Factory::orderBy('name')->get();
        $locations   = \App\Models\System\Location::orderBy('name')->get();
        $types       = \App\Models\AssetType::orderBy('name')->get();
        $vendors     = \App\Models\Vendor::orderBy('name')->get();
        return view('assets.create', compact('statuses','departments','factories','locations','types','vendors'));
    }

    /**
     * Display the specified asset.
     */
    public function show(Asset $asset)
    {
        $asset->load(['status', 'type', 'vendor', 'department', 'factory', 'location', 'assignments', 'maintenanceTickets', 'auditItems']);
        
        return view('assets.show', compact('asset'));
    }

    /**
     * Store a newly created asset in storage.
     */
    public function store(AssetRequest $request)
    {
        $data = $request->validated();
        $asset = Asset::create($data);
        
        // Handle file uploads to dedicated columns
        if ($request->hasFile('invoice')) {
            $invoiceFile = $request->file('invoice');
            try {
                $path = $invoiceFile->storeAs(
                    "assets/{$asset->id}",
                    'invoice.' . $invoiceFile->getClientOriginalExtension(),
                    'public'
                );
                $asset->update(['invoice_path' => $path]);
            } catch (\Exception $e) {
                \Log::error('Invoice upload failed', ['error' => $e->getMessage()]);
            }
        }
        
        if ($request->hasFile('photo')) {
            $photoFile = $request->file('photo');
            try {
                $extension = $photoFile->getClientOriginalExtension();
                $filename = 'photo.' . $extension;
                
                $path = $photoFile->storeAs(
                    "assets/{$asset->id}",
                    $filename,
                    'public'
                );
                $asset->update(['photo_path' => $path]);
                
                \Log::info('Photo uploaded successfully', [
                    'asset_id' => $asset->id,
                    'original_name' => $photoFile->getClientOriginalName(),
                    'stored_path' => $path,
                    'extension' => $extension
                ]);
            } catch (\Exception $e) {
                \Log::error('Photo upload failed', ['error' => $e->getMessage()]);
            }
        }
        return redirect()->route('assets.index')->with('ok','Asset created successfully');
    }

    /**
     * Show the form for editing the specified asset.
     */
    public function edit(Asset $asset)
    {
        $statuses    = AssetStatus::where('visible', true)->orderBy('label')->get();
        $departments = \App\Models\System\Department::orderBy('name')->get();
        $factories   = \App\Models\System\Factory::orderBy('name')->get();
        $locations   = \App\Models\System\Location::orderBy('name')->get();
        $types       = \App\Models\AssetType::orderBy('name')->get();
        $vendors     = \App\Models\Vendor::orderBy('name')->get();
        return view('assets.edit', compact('asset','statuses','departments','factories','locations','types','vendors'));
    }

    /**
     * Update the specified asset in storage.
     */
    public function update(AssetRequest $request, Asset $asset)
    {
        // Manual file validation
        $request->validate([
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'invoice' => 'nullable|file|mimes:pdf|max:5120',
        ]);
        
        $data = $request->validated();
        $asset->update($data);
        
        // Handle file uploads to dedicated columns
        if ($request->hasFile('invoice')) {
            $invoiceFile = $request->file('invoice');
            try {
                $path = $invoiceFile->storeAs(
                    "assets/{$asset->id}",
                    'invoice.' . $invoiceFile->getClientOriginalExtension(),
                    'public'
                );
                $asset->update(['invoice_path' => $path]);
            } catch (\Exception $e) {
                \Log::error('Invoice upload failed', ['error' => $e->getMessage()]);
            }
        }
        
        if ($request->hasFile('photo')) {
            $photoFile = $request->file('photo');
            try {
                $extension = $photoFile->getClientOriginalExtension();
                $filename = 'photo.' . $extension;
                
                $path = $photoFile->storeAs(
                    "assets/{$asset->id}",
                    $filename,
                    'public'
                );
                $asset->update(['photo_path' => $path]);
                
                \Log::info('Photo updated successfully', [
                    'asset_id' => $asset->id,
                    'original_name' => $photoFile->getClientOriginalName(),
                    'stored_path' => $path,
                    'extension' => $extension
                ]);
            } catch (\Exception $e) {
                \Log::error('Photo upload failed', ['error' => $e->getMessage()]);
            }
        }
        return redirect()->route('assets.index')->with('ok','Asset updated successfully');
    }

    /**
     * Remove the specified asset from storage (soft delete).
     */
    public function destroy(Asset $asset)
    {
        $asset->delete();
        return back()->with('ok','Asset deleted successfully');
    }
}