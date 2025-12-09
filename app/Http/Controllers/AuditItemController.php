<?php

namespace App\Http\Controllers;

use App\Models\AuditItem;
use Illuminate\Http\Request;

/**
 * AuditItemController
 * 
 * Handles individual audit item operations like updating condition,
 * location, and notes during an audit session.
 */
class AuditItemController extends Controller
{
    /**
     * Update an audit item with check results
     */
    public function update(Request $request, AuditItem $auditItem)
    {
        // Validate that the audit session is still in progress
        if ($auditItem->auditSession->status !== 'in_progress') {
            return redirect()->route('audits.show', $auditItem->audit_session_id)
                           ->with('error', 'Cannot update items. Audit session is not in progress.');
        }

        $validated = $request->validate([
            'condition' => 'required|in:new,good,fair,poor,missing',
            'current_location' => 'nullable|string|max:255',
            'found_location_text' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'is_missing' => 'nullable|boolean'
        ]);
        
        // Set audit timestamp and user
        $validated['checked_at'] = now();
        $validated['checked_by'] = auth()->id();
        
        // Handle missing checkbox
        $validated['is_missing'] = $request->has('is_missing');
        
        // If marked as missing, set condition to missing
        if ($validated['is_missing']) {
            $validated['condition'] = 'missing';
            $validated['current_location'] = null; // Clear location if missing
            $validated['found_location_text'] = null; // Clear found location if missing
        }
        
        $auditItem->update($validated);
        
        // Get asset name for message
        $assetName = $auditItem->asset->name ?? 'Asset #' . $auditItem->asset_id;
        
        $message = $validated['is_missing'] 
                  ? "Asset '{$assetName}' marked as missing"
                  : "Asset '{$assetName}' checked successfully - Condition: " . ucfirst($validated['condition']);
        
        return redirect()->route('audits.show', $auditItem->audit_session_id)
                        ->with('ok', $message);
    }
}
