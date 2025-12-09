<?php

namespace App\Http\Controllers;

use App\Models\Request;
use App\Models\RequestItem;
use App\Models\AssetType;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;

/**
 * RequestController
 *
 * Manages asset requests. Supports creating a request with multiple items
 * and listing existing requests. The approval workflow and SLA logic are
 * not implemented here but can be built on top of this foundation.
 */
class RequestController extends Controller
{
    public function index()
    {
        $requests = Request::with(['requester','requestedFor'])->orderByDesc('id')->paginate(15);
        return view('requests.index', compact('requests'));
    }
    public function create()
    {
        $types = AssetType::orderBy('name')->get();
        $users = \App\Models\User::orderBy('name')->get();
        $departments = \App\Models\System\Department::orderBy('name')->get();
        return view('requests.create', compact('types','users','departments'));
    }

    public function show(Request $request)
    {
        $request->load(['requester', 'requestedFor', 'department', 'items.assetType', 'approvals.approver']);
        return view('requests.show', compact('request'));
    }
    public function store(HttpRequest $request)
    {
        $validated = $request->validate([
            'requested_for_id' => 'nullable|exists:users,id',
            'department_id'    => 'nullable|exists:system_departments,id',
            'priority'         => 'required|in:low,normal,high',
            'needed_by'        => 'nullable|date',
            // items as arrays
            'items.*.asset_type_id' => 'nullable|exists:asset_types,id',
            'items.*.catalog_sku'   => 'nullable|string|max:255',
            'items.*.quantity'      => 'required|integer|min:1',
            'items.*.justification' => 'nullable|string',
        ]);
        DB::transaction(function() use ($request, $validated) {
            $requestNo = 'REQ-' . now()->format('Ymd') . '-' . str_pad((int) (Request::max('id') + 1), 4, '0', STR_PAD_LEFT);
            $req = Request::create([
                'request_no'       => $requestNo,
                'requester_id'     => auth()->id() ?? 1,
                'requested_for_id' => $validated['requested_for_id'] ?? null,
                'department_id'    => $validated['department_id'] ?? null,
                'priority'         => $validated['priority'],
                'needed_by'        => $validated['needed_by'] ?? null,
                'status'           => 'submitted',
                'items_count'      => count($request->input('items', [])),
                'qty_total'        => collect($request->input('items', []))->sum('quantity'),
            ]);
            foreach ($request->input('items', []) as $item) {
                $req->items()->create([
                    'asset_type_id' => $item['asset_type_id'] ?? null,
                    'catalog_sku'   => $item['catalog_sku'] ?? null,
                    'quantity'      => $item['quantity'],
                    'justification' => $item['justification'] ?? null,
                ]);
            }
        });
        return redirect()->route('requests.index')->with('ok','Request submitted');
    }
    public function edit(Request $request)
    {
        $types = AssetType::orderBy('name')->get();
        $users = \App\Models\User::orderBy('name')->get();
        $departments = \App\Models\System\Department::orderBy('name')->get();
        return view('requests.edit', compact('request', 'types','users','departments'));
    }
    public function update(HttpRequest $httpRequest, Request $request)
    {
        $validated = $httpRequest->validate([
            'requested_for_id' => 'nullable|exists:users,id',
            'department_id'    => 'nullable|exists:system_departments,id',
            'priority'         => 'required|in:low,normal,high',
            'needed_by'        => 'nullable|date',
            // items as arrays
            'items.*.asset_type_id' => 'nullable|exists:asset_types,id',
            'items.*.catalog_sku'   => 'nullable|string|max:255',
            'items.*.quantity'      => 'required|integer|min:1',
            'items.*.justification' => 'nullable|string',
        ]);

        DB::transaction(function() use ($httpRequest, $validated, $request) {
            $request->update([
                'requested_for_id' => $validated['requested_for_id'] ?? null,
                'department_id'    => $validated['department_id'] ?? null,
                'priority'         => $validated['priority'],
                'needed_by'        => $validated['needed_by'] ?? null,
                'items_count'      => count($httpRequest->input('items', [])),
                'qty_total'        => collect($httpRequest->input('items', []))->sum('quantity'),
            ]);

            // Delete existing items and recreate
            $request->items()->delete();
            
            foreach ($httpRequest->input('items', []) as $item) {
                $request->items()->create([
                    'asset_type_id' => $item['asset_type_id'] ?? null,
                    'catalog_sku'   => $item['catalog_sku'] ?? null,
                    'quantity'      => $item['quantity'],
                    'justification' => $item['justification'] ?? null,
                ]);
            }
        });
        return redirect()->route('requests.show', $request)->with('ok','Request updated successfully');
    }
    public function destroy(Request $req)
    {
        $req->delete();
        return redirect()->route('requests.index')->with('ok','Request deleted');
    }
}