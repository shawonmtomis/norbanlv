@extends('layouts.vertical', ['title' => 'Finalized Pivot'])

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Finalized Pivot', 'title' => 'Pivot Snapshot'])

<style>
.btn-sm { padding: 2px 6px !important; font-size: 11px !important; line-height: 1.2 !important; }
</style>

<div class="row">
    <div class="col-xxl-12">
        <div class="card shadow">
            <div class="card-body p-2">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="mb-0">{{ $displayName ?? $pivot->name }}</h4>
                    <div class="d-flex">
                        <a href="{{ route('requisitions.knit-woven.pivot.finalized.index') }}" class="btn btn-outline-secondary btn-sm me-2">Back to Finalized</a>
                        <a href="{{ route('requisitions.knit-woven.pivot.finalized.print', $pivot) }}" target="_blank" class="btn btn-outline-primary btn-sm">Print</a>
                        <a href="{{ route('requisitions.knit-woven.pivot', ['load_snapshot'=>$pivot->id]) }}" class="btn btn-warning btn-sm ms-2">Load into Pivot</a>
                    </div>
                </div>

                {{-- Approve / Reject / Restore / Delete --}}
                <div class="d-flex justify-content-end mb-3">
                    @can('approve', App\Models\RequisitionPivot::class)
                        @if($pivot->status !== 'approved')
                            <form method="POST" action="{{ route('requisitions.knit-woven.pivot.finalized.approve', $pivot) }}" class="ms-2">@csrf
                                <button class="btn btn-success btn-sm">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('requisitions.knit-woven.pivot.finalized.reject', $pivot) }}" class="ms-2">@csrf
                                <button class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        @endif
                    @endcan

                    @php
                        $canDeleteFallback = auth()->check() &&
                            (auth()->user()->hasRole(['Super Admin','Admin'])
                            || auth()->user()->hasPermission('knit-woven-requisitions.delete')
                            || auth()->user()->can('delete', $pivot));
                    @endphp

                    @if($pivot->trashed())
                        @php
                            $canRestore = auth()->check() &&
                                (auth()->user()->hasRole(['Super Admin','Admin'])
                                || auth()->user()->hasPermission('knit-woven-requisitions.delete')
                                || auth()->user()->can('restore', $pivot));
                        @endphp
                        @if($canRestore)
                            <form method="POST" action="{{ route('requisitions.knit-woven.pivot.finalized.restore', $pivot) }}" class="ms-2" onsubmit="return confirm('Restore this finalized pivot snapshot?');">@csrf
                                <button class="btn btn-outline-success btn-sm">Restore</button>
                            </form>
                        @endif
                        @if(auth()->check() && (auth()->user()->hasRole(['Super Admin','Admin']) || auth()->user()->hasPermission('knit-woven-requisitions.delete')))
                            <form method="POST" action="{{ route('requisitions.knit-woven.pivot.finalized.delete', $pivot) }}" class="ms-2" onsubmit="return confirm('Permanently delete this finalized pivot snapshot?');">@csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete Permanently</button>
                            </form>
                        @endif
                    @else
                        @if($canDeleteFallback)
                            <form method="POST" action="{{ route('requisitions.knit-woven.pivot.finalized.delete', $pivot) }}" class="ms-2" onsubmit="return confirm('Delete this finalized pivot snapshot?');">@csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        @endif
                    @endif
                </div>

                @php
                    $dollarRate = (float) ($pivot->totals['dollar_rate'] ?? 0);
                    $overrides = $pivot->totals['overrides'] ?? [];
                    $knitDisplay = isset($overrides['knit_cost_override']) ? (float) $overrides['knit_cost_override'] : ($pivot->totals['knit_total'] ?? 0);
                    $dyeDisplay  = isset($overrides['dye_cost_override'])  ? (float) $overrides['dye_cost_override']  : ($pivot->totals['dye_total'] ?? 0);
                    $accDisplay  = isset($overrides['acc_cost_override'])  ? (float) $overrides['acc_cost_override']  : ($pivot->totals['accessories_total'] ?? 0);
                    $embDisplay  = isset($overrides['emb_cost_override'])  ? (float) $overrides['emb_cost_override']  : ($pivot->totals['embellishment_total'] ?? 0);
                    $others = (float) ($pivot->totals['others'] ?? 0);
                    // compute yarn/woven costs from stored totals or fallback to sum of row_value
                    $rowValueYarn = 0; $rowValueWoven = 0;
                    foreach ($pivot->rows['yarn'] ?? [] as $r) { $rowValueYarn += (float) ($r['row_value'] ?? 0); }
                    foreach ($pivot->rows['woven'] ?? [] as $r) { $rowValueWoven += (float) ($r['row_value'] ?? 0); }
                    $yarnCostSaved = (float) ($pivot->totals['yarn_cost'] ?? $rowValueYarn);
                    $wovenCostSaved = (float) ($pivot->totals['woven_cost'] ?? $rowValueWoven);
                    $totalFob = (float) ($pivot->totals['total_fob'] ?? ($yarnCostSaved + $wovenCostSaved + $knitDisplay + $dyeDisplay + $accDisplay + $embDisplay + $others));
                    $isTotalFobStored = isset($pivot->totals['total_fob']) && (float)$pivot->totals['total_fob'] > 0;
                @endphp

                {{-- Snapshot Details & Totals (Professional Look) --}}
                <div class="row g-3 mb-4">

                {{-- Snapshot Details Card --}}
                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white py-2">
                            <h6 class="mb-0">Snapshot Details</h6>
                        </div>
                        <div class="card-body p-3">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <strong>Finalized by:</strong> <span>{{ $pivot->user?->name ?? 'N/A' }}</span>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <strong>Finalized at:</strong> <span>{{ $pivot->finalized_at?->toDateTimeString() ?? '-' }}</span>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <strong>Status:</strong>
                                    @php
                                        $status = $pivot->status ?? 'pending';
                                        $statusClass = match(strtolower($status)) {
                                            'approved' => 'text-success fw-bold',
                                            'rejected' => 'text-danger fw-bold',
                                            'pending'  => 'text-warning fw-bold',
                                            default    => 'fw-bold',
                                        };
                                    @endphp
                                    <span class="{{ $statusClass }}">{{ ucfirst($status) }}</span>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <strong>Approved by:</strong> <span>{{ $pivot->approvedBy?->name ?? '-' }}</span>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <strong>Approved at:</strong> <span>{{ $pivot->approved_at?->toDateTimeString() ?? '-' }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>


                    {{-- Totals Card --}}
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-success text-white py-2">
                                <h6 class="mb-0">Totals</h6>
                            </div>
                            <div class="card-body p-3">
                                <table class="table table-sm table-striped table-hover mb-0">
                                    <tbody>
                                        <tr><th>Yarn Cost</th><td>${{ number_format($pivot->totals['yarn_cost'] ?? 0,2) }}</td></tr>
                                        <tr><th>Knitting Cost</th><td>${{ number_format($knitDisplay,2) }}</td></tr>
                                        <tr><th>Dyeing & Finishing Cost</th><td>${{ number_format($dyeDisplay,2) }}</td></tr>
                                        <tr><th>Woven Cost</th><td>${{ number_format($pivot->totals['woven_cost'] ?? 0,2) }}</td></tr>
                                        <tr><th>Accessories Cost</th><td>${{ number_format($accDisplay,2) }}</td></tr>
                                        <tr><th>Embellishment Cost</th><td>${{ number_format($embDisplay,2) }}</td></tr>
                                        <tr><th>CM, Utilities, Rent & Others</th><td>${{ number_format($others,2) }}</td></tr>
                                        <tr class="fw-bold"><th>Total FOB</th><td>${{ number_format($totalFob,2) }} @if(!$isTotalFobStored) <small class="text-muted">(computed)</small> @endif</td></tr>
                                        <tr><th>Dollar Rate (BDT)</th><td>{{ $pivot->totals['dollar_rate'] ?? '' }}</td></tr>
                                        <tr><th>Accessories Currency</th><td>{{ $pivot->totals['accessories_currency'] ?? '' }}</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                {{-- Yarn Rows --}}
                <h6>Yarn</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>#</th><th>Count</th><th>Composition</th><th>Fabric Type</th>
                                <th>Total Req</th><th>Use From Stock</th><th>Need</th>
                                   @foreach($pivot->supplier_headers['yarn'] ?? [] as $hidx => $supId)
                                       @php
                                           $supplierId = null; $supplierName = null;
                                           if (is_array($supId)) {
                                               // If snapshot stored a name, prefer it
                                               if (!empty($supId['name'])) { $supplierName = $supId['name']; }
                                               $supplierId = $supId['supplier_id'] ?? $supId['id'] ?? null;
                                           } elseif (is_object($supId)) {
                                               $supplierName = $supId->name ?? null; $supplierId = $supId->supplier_id ?? $supId->id ?? null;
                                           } else {
                                               // if scalar value is string and non-numeric, treat as name
                                               if (!is_numeric($supId) && !empty($supId)) { $supplierName = (string)$supId; }
                                               else { $supplierId = $supId; }
                                           }
                                           if (!$supplierName && $supplierId) { $supplierName = optional(\App\Models\System\Supplier::find($supplierId))->name; }
                                       @endphp
                                       <th>{{ $supplierName ?? 'Supplier '.($hidx+1) }}</th>
                                   @endforeach
                                <th>Unit Price</th><th>Row Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pivot->rows['yarn'] ?? [] as $idx => $row)
                                <tr>
                                    <td>{{ $idx+1 }}</td>
                                    <td>{{ $row['yarn_count'] ?? '' }}</td>
                                    <td>{{ $row['composition'] ?? '' }}</td>
                                    <td>{{ $row['fabric_type'] ?? '' }}</td>
                                    <td>{{ number_format($row['total_req'] ?? 0,3) }}</td>
                                    <td>{{ number_format($row['use_from_stock'] ?? 0,3) }}</td>
                                    <td>{{ number_format($row['need_to_purchase'] ?? 0,3) }}</td>
                                    @foreach($pivot->supplier_headers['yarn'] ?? [] as $hidx => $supId)
                                        @php
                                            $price = '';
                                            if(!empty($row['supplier_prices']) && is_array($row['supplier_prices'])){
                                                // Prefer mapping by header index when present (interop with older snapshots)
                                                if (isset($row['supplier_prices'][$hidx]) && isset($row['supplier_prices'][$hidx]['price']) && $row['supplier_prices'][$hidx]['price'] !== '') {
                                                    $price = number_format((float)$row['supplier_prices'][$hidx]['price'], 2);
                                                } else {
                                                    foreach($row['supplier_prices'] as $sp){
                                                        if (is_array($supId)) {
                                                            $supIdScalar = $supId['supplier_id'] ?? $supId['id'] ?? null;
                                                        } elseif (is_object($supId)) {
                                                            $supIdScalar = $supId->supplier_id ?? $supId->id ?? null;
                                                        } else {
                                                            $supIdScalar = $supId;
                                                        }
                                                        $spSupplier = $sp['supplier_id'] ?? $sp['mill_id'] ?? null;
                                                        if ($spSupplier && $supIdScalar && $spSupplier == $supIdScalar) { $price = number_format((float)($sp['price'] ?? 0), 2); break; }
                                                    }
                                                }
                                            }
                                        @endphp
                                        <td>{{ $price }}</td>
                                    @endforeach
                                    <td>{{ number_format($row['unit_price']??0,4) }}</td>
                                    <td>{{ number_format($row['row_value']??0,2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- Woven Rows --}}
                <h6>Woven</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>#</th><th>Style</th><th>Composition</th><th>Fabrication</th>
                                <th>Total Req</th><th>Use From Stock</th><th>Need</th>
                                   @foreach($pivot->supplier_headers['woven'] ?? [] as $hidx => $supId)
                                       @php
                                           $sid = null; $supplierName = null;
                                           if (is_array($supId)) {
                                               if (!empty($supId['name'])) { $supplierName = $supId['name']; }
                                               $sid = $supId['supplier_id'] ?? $supId['id'] ?? null;
                                           } elseif (is_object($supId)) {
                                               $supplierName = $supId->name ?? null; $sid = $supId->supplier_id ?? $supId->id ?? null;
                                           } else {
                                               if (!is_numeric($supId) && !empty($supId)) { $supplierName = (string)$supId; }
                                               else { $sid = $supId; }
                                           }
                                           if (!$supplierName && $sid) $supplierName = optional(\App\Models\System\Supplier::find($sid))->name;
                                       @endphp
                                       <th>{{ $supplierName ?? 'Supplier '.($hidx+1) }}</th>
                                   @endforeach
                                <th>Unit Price</th><th>Row Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pivot->rows['woven'] ?? [] as $idx => $row)
                                <tr>
                                    <td>{{ $idx+1 }}</td>
                                    <td>{{ $row['style'] ?? '' }}</td>
                                    <td>{{ $row['composition'] ?? '' }}</td>
                                    <td>{{ $row['fabrication'] ?? '' }}</td>
                                    <td>{{ number_format($row['total_req'] ?? 0,3) }}</td>
                                    <td>{{ number_format($row['use_from_stock'] ?? 0,3) }}</td>
                                    <td>{{ number_format($row['need_to_purchase'] ?? 0,3) }}</td>
                                    @foreach($pivot->supplier_headers['woven'] ?? [] as $hidx => $supId)
                                        @php
                                            $price = '';
                                            if(!empty($row['supplier_prices']) && is_array($row['supplier_prices'])){
                                                if (isset($row['supplier_prices'][$hidx]) && isset($row['supplier_prices'][$hidx]['price']) && $row['supplier_prices'][$hidx]['price'] !== '') {
                                                    $price = number_format((float)$row['supplier_prices'][$hidx]['price'], 2);
                                                } else {
                                                    foreach($row['supplier_prices'] as $sp){
                                                        if (is_array($supId)) {
                                                            $supIdScalar = $supId['supplier_id'] ?? $supId['id'] ?? null;
                                                        } elseif (is_object($supId)) {
                                                            $supIdScalar = $supId->supplier_id ?? $supId->id ?? null;
                                                        } else {
                                                            $supIdScalar = $supId;
                                                        }
                                                        $spSupplier = $sp['supplier_id'] ?? $sp['mill_id'] ?? null;
                                                        if ($spSupplier && $supIdScalar && $spSupplier == $supIdScalar) { $price = number_format((float)($sp['price'] ?? 0), 2); break; }
                                                    }
                                                }
                                            }
                                        @endphp
                                        <td>{{ $price }}</td>
                                    @endforeach
                                    <td>{{ number_format($row['unit_price']??0,4) }}</td>
                                    <td>{{ number_format($row['row_value']??0,2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
