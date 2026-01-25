<?php

namespace App\Http\Controllers;

use App\Models\AssetAssignment;
use App\Models\Assets\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

/**
 * AssignmentController
 *
 * Handles assigning and returning assets to/from users or departments. The
 * assign form lists available assets (in stock) and users. On assignment
 * the asset's status is updated to 'assigned' and its holder fields are
 * populated. On return the assignment is marked returned and the asset is
 * marked back as 'in_stock'.
 */
class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = AssetAssignment::with(['asset', 'assignee'])
            ->orderByDesc('id')
            ->paginate(20);
        return view('assignments.index', compact('assignments'));
    }
    public function create()
    {
        // list assets that are in stock
        $assets = Asset::whereHas('status', function($q) {
            $q->where('code', 'in_stock');
        })->orderBy('name')->get();
        // list users (assuming User model exists)
        $users = \App\Models\User::orderBy('name')->get();
        $departments = \App\Models\System\Department::orderBy('name')->get();
        return view('assignments.create', compact('assets', 'users', 'departments'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id'     => 'required|exists:assets,id',
            'assignee_type'=> 'required|string|in:App\Models\User,App\Models\System\Department',
            'assignee_id'  => 'required|integer',
            'assigned_at'  => 'required|date',
            'expected_return_at' => 'nullable|date',
            'condition_out'=> 'nullable|in:new,good,fair,poor',
            'remarks'      => 'nullable|string',
        ]);
        DB::transaction(function() use ($validated) {
            $asset = Asset::findOrFail($validated['asset_id']);
            // create assignment
            $assignment = AssetAssignment::create([
                'asset_id'          => $validated['asset_id'],
                'assignee_type'     => $validated['assignee_type'],
                'assignee_id'       => $validated['assignee_id'],
                'assigned_at'       => $validated['assigned_at'],
                'expected_return_at'=> $validated['expected_return_at'] ?? null,
                'condition_out'     => $validated['condition_out'] ?? null,
                'status'            => 'active',
                'remarks'           => $validated['remarks'] ?? null,
            ]);
            // update asset status to assigned and holder
            $asset->update([
                'asset_status_id'   => \App\Models\Assets\AssetStatus::where('code','assigned')->value('id'),
                'current_holder_type' => $validated['assignee_type'],
                'current_holder_id'   => $validated['assignee_id'],
            ]);
        });
        return redirect()->route('assets.assign.index')->with('ok', 'Asset assigned successfully');
    }
    public function returnAsset(Request $request, AssetAssignment $assignment)
    {
        $validated = $request->validate([
            'returned_at'   => 'required|date',
            'condition_in'  => 'nullable|in:new,good,fair,poor',
            'remarks'       => 'nullable|string',
        ]);
        DB::transaction(function() use ($assignment, $validated) {
            // mark assignment returned
            $assignment->update([
                'returned_at'  => $validated['returned_at'],
                'condition_in' => $validated['condition_in'] ?? null,
                'status'       => 'returned',
                'remarks'      => $validated['remarks'] ?? $assignment->remarks,
            ]);
            // update asset status back to in_stock and clear holder
            $asset = $assignment->asset;
            $asset->update([
                'asset_status_id'      => \App\Models\Assets\AssetStatus::where('code','in_stock')->value('id'),
                'current_holder_type'  => null,
                'current_holder_id'    => null,
            ]);
        });
        return redirect()->route('assets.assign.index')->with('ok', 'Asset returned successfully');
    }
}
