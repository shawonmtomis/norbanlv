<?php

namespace App\Http\Controllers;

use App\Models\AuditSession;
use Illuminate\Http\Request;

/**
 * AuditController
 *
 * Manages audit sessions. You can create an audit session specifying a name,
 * scope and scheduled date. Editing a session allows you to update its
 * status or notes. Implementing scanning of assets and recording audit
 * items would be done in a separate controller or method.
 */
class AuditController extends Controller
{
    public function index()
    {
        $sessions = AuditSession::orderByDesc('id')->paginate(15);
        return view('audits.index', compact('sessions'));
    }
    public function create()
    {
        return view('audits.create');
    }
    
    public function show(AuditSession $audit)
    {
        $audit->load(['creator', 'items.asset', 'items.checkedBy']);
        return view('audits.show', ['session' => $audit]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'scheduled_for' => 'nullable|date',
            'scope'         => 'nullable|array',
            'scope.type'    => 'nullable|string|in:department,factory,location,asset_type',
            'scope.value'   => 'nullable|string',
            'description'   => 'nullable|string',
            'notes'         => 'nullable|string',
        ]);
        
        // JSON encode scope if present
        $validated['scope'] = $validated['scope'] ?? [];
        $validated['created_by'] = auth()->id();
        
        $audit = AuditSession::create($validated);
        
        // Generate scope description for display
        $scopeDescription = $this->generateScopeDescription($validated['scope']);
        if ($scopeDescription) {
            $audit->update(['description' => ($validated['description'] ?? '') . "\nScope: " . $scopeDescription]);
        }
        
        return redirect()->route('audits.index')->with('ok','Audit session created successfully');
    }
    public function edit(AuditSession $audit)
    {
        return view('audits.edit', ['session' => $audit]);
    }
    public function update(Request $request, AuditSession $audit)
    {
        // Add logging for debugging
        \Log::info('Audit Update Request', [
            'audit_id' => $audit->id,
            'request_data' => $request->all(),
            'current_status' => $audit->status
        ]);
        
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'scheduled_for' => 'nullable|date',
            'scope'         => 'nullable|array',
            'status'        => 'nullable|in:scheduled,in_progress,completed,cancelled',
            'notes'         => 'nullable|string',
        ]);
        
        $validated['scope'] = $validated['scope'] ?? $audit->scope;
        
        // If status is being changed to in_progress and started_at is null, set it and create audit items
        if (isset($validated['status']) && $validated['status'] === 'in_progress' && !$audit->started_at) {
            $validated['started_at'] = now();
            
            // Create audit items for all assets if none exist
            if ($audit->items()->count() === 0) {
                $itemsCreated = $this->createAuditItems($audit);
                \Log::info('Audit Items Created', ['count' => $itemsCreated]);
            }
        }
        
        // If status is being changed to completed and ended_at is null, set it
        if (isset($validated['status']) && $validated['status'] === 'completed' && !$audit->ended_at) {
            $validated['ended_at'] = now();
        }
        
        $audit->update($validated);
        
        $message = 'Audit session updated';
        if (isset($validated['status']) && $validated['status'] === 'in_progress') {
            $itemCount = $audit->items()->count();
            $message = 'Audit session started successfully. ' . $itemCount . ' assets added for auditing.';
        }
        
        return redirect()->route('audits.show', $audit)->with('ok', $message);
    }
    
    /**
     * Complete an audit session
     */
    public function complete(AuditSession $audit)
    {
        // Validate that audit is in progress
        if ($audit->status !== 'in_progress') {
            return redirect()->route('audits.show', $audit)
                ->with('error', 'Only audits in progress can be completed.');
        }

        // Check if all items have been checked
        $totalItems = $audit->items()->count();
        $checkedItems = $audit->items()->whereNotNull('checked_at')->count();
        
        if ($totalItems > 0 && $checkedItems < $totalItems) {
            $pendingCount = $totalItems - $checkedItems;
            return redirect()->route('audits.show', $audit)
                ->with('warning', "Cannot complete audit. {$pendingCount} items are still pending check.");
        }

        // Mark audit as completed
        $audit->update([
            'status' => 'completed',
            'ended_at' => now(),
            'notes' => $audit->notes . "\n\nCompleted on " . now()->format('F d, Y g:i A') . 
                      " by " . auth()->user()->name . 
                      "\nTotal Items: {$totalItems}, Checked: {$checkedItems}"
        ]);

        return redirect()->route('audits.show', $audit)
            ->with('success', 'Audit session completed successfully!');
    }

    /**
     * Generate audit report
     */
    public function report(AuditSession $audit)
    {
        $audit->load(['creator', 'items.asset', 'items.checkedBy']);
        
        // Generate statistics
        $stats = [
            'total' => $audit->items->count(),
            'checked' => $audit->items->whereNotNull('checked_at')->count(),
            'missing' => $audit->items->where('is_missing', true)->count(),
            'conditions' => [
                'new' => $audit->items->where('condition', 'new')->count(),
                'good' => $audit->items->where('condition', 'good')->count(),
                'fair' => $audit->items->where('condition', 'fair')->count(),
                'poor' => $audit->items->where('condition', 'poor')->count(),
            ],
            'locations_updated' => $audit->items->whereNotNull('current_location')->count(),
        ];

        return view('audits.report', compact('audit', 'stats'));
    }

    /**
     * Generate human-readable scope description
     */
    private function generateScopeDescription($scope)
    {
        if (!is_array($scope) || !isset($scope['type']) || !isset($scope['value'])) {
            return null;
        }

        $type = $scope['type'];
        $value = $scope['value'];

        try {
            switch ($type) {
                case 'department':
                    $dept = \App\Models\System\Department::find($value);
                    return $dept ? "Department: {$dept->name}" : "Department: Unknown";
                    
                case 'factory':
                    $factory = \App\Models\System\Factory::find($value);
                    return $factory ? "Factory: {$factory->name}" : "Factory: Unknown";
                    
                case 'location':
                    $location = \App\Models\System\Location::find($value);
                    return $location ? "Location: {$location->name}" : "Location: Unknown";
                    
                case 'asset_type':
                    $assetType = \App\Models\AssetType::find($value);
                    return $assetType ? "Asset Type: {$assetType->name}" : "Asset Type: Unknown";
                    
                default:
                    return "Custom scope: {$type}";
            }
        } catch (\Exception $e) {
            return "Scope: {$type} (ID: {$value})";
        }
    }

    /**
     * Create audit items for an audit session based on scope
     */
    protected function createAuditItems(AuditSession $audit)
    {
        $query = \App\Models\Assets\Asset::query();
        
        // Apply scope filtering if defined
        if ($audit->scope && is_array($audit->scope)) {
            $scopeType = $audit->scope['type'] ?? null;
            $scopeValue = $audit->scope['value'] ?? null;
            
            if ($scopeType && $scopeValue) {
                switch ($scopeType) {
                    case 'department':
                        $query->where('department_id', $scopeValue);
                        break;
                    case 'factory':
                        $query->where('factory_id', $scopeValue);
                        break;
                    case 'location':
                        $query->where('location_id', $scopeValue);
                        break;
                    case 'asset_type':
                        $query->where('asset_type_id', $scopeValue);
                        break;
                }
            }
        }
        
        // Get assets that should be audited (active assets)
        $assets = $query->whereHas('status', function($q) {
            $q->whereIn('code', ['in_stock', 'assigned']);
        })->get();
        
        \Log::info('Assets for audit', [
            'count' => $assets->count(), 
            'audit_id' => $audit->id,
            'scope' => $audit->scope
        ]);
        
        // Create audit items
        $itemsCreated = 0;
        foreach ($assets as $asset) {
            \App\Models\AuditItem::create([
                'audit_session_id' => $audit->id,
                'asset_id' => $asset->id,
                'condition' => null, // Will be set when checked
                'found_location_text' => $asset->location_text,
                'current_location' => null, // Will be updated during audit
                'holder_snapshot_type' => $asset->current_holder_type,
                'holder_snapshot_id' => $asset->current_holder_id,
                'is_missing' => false,
                'checked_at' => null,
                'checked_by' => null,
                'note' => null,
                'notes' => null,
            ]);
            $itemsCreated++;
        }
        
        return $itemsCreated;
    }
    public function destroy(AuditSession $audit)
    {
        $audit->delete();
        return redirect()->route('audits.index')->with('ok','Audit session deleted');
    }
    
    /**
     * Start an audit session
     */
    public function start(AuditSession $audit)
    {
        // Check if audit can be started
        if ($audit->status === 'completed') {
            return redirect()->route('audits.show', $audit)->with('error', 'Cannot start a completed audit.');
        }
        
        if ($audit->status === 'in_progress') {
            return redirect()->route('audits.show', $audit)->with('info', 'Audit is already in progress.');
        }
        
        // Update audit status
        $audit->update([
            'status' => 'in_progress',
            'started_at' => now()
        ]);
        
        // Create audit items if none exist
        $itemsCreated = 0;
        if ($audit->items()->count() === 0) {
            $itemsCreated = $this->createAuditItems($audit);
        }
        
        $message = 'Audit session started successfully!';
        if ($itemsCreated > 0) {
            $message .= " {$itemsCreated} assets added for auditing.";
        }
        
        return redirect()->route('audits.show', $audit)->with('ok', $message);
    }
}