@extends('layouts.vertical', ['title' => 'Knit & Woven Pivot Snapshot - Print'])

@section('content')
    <div class="container">
        <h2 class="mb-3">Pivot Snapshot: {{ $displayName ?? $pivot->name ?? ('Pivot #' . $pivot->id) }}</h2>
        <p class="text-muted">Finalized at: {{ $pivot->finalized_at }} by {{ optional($pivot->user)->name }}</p>

        <div class="mb-3">
            <h4>Supplier Headers (Yarn)</h4>
            <ul>
                @foreach($pivot->supplier_headers['yarn'] ?? [] as $idx => $sup)
                    @php
                        $sid = null; $supName = null;
                        if (is_array($sup)) {
                            $supName = $sup['name'] ?? null;
                            $sid = $sup['supplier_id'] ?? $sup['id'] ?? null;
                        } elseif (is_object($sup)) {
                            $supName = $sup->name ?? null; $sid = $sup->supplier_id ?? $sup->id ?? null;
                        } else {
                            if (!is_numeric($sup) && !empty($sup)) $supName = (string)$sup; else $sid = $sup;
                        }
                    @endphp
                    <li>{{ $idx + 1 }}: {{ $supName ?? ( $sid ? \App\Models\System\Supplier::find($sid)?->name : 'N/A' ) }} (ID: {{ $sid }})</li>
                @endforeach
            </ul>
        </div>

        <div class="mb-3">
            <h4>Yarn Rows</h4>
            <table class="table table-sm table-bordered">
                <thead>
                <tr>
                    <th>S/L</th>
                    <th>Yarn Count</th>
                    <th>Composition</th>
                    <th>Fabric Type</th>
                    <th>Total Req Yarn (Kg)</th>
                    <th>Use From Stock</th>
                    <th>Need to Purchase</th>
                    @foreach($pivot->supplier_headers['yarn'] ?? [] as $hidx => $supId)
                        @php
                            $sid = null; $supName = null;
                            if (is_array($supId)) {
                                $supName = $supId['name'] ?? null;
                                $sid = $supId['supplier_id'] ?? $supId['id'] ?? null;
                            } elseif (is_object($supId)) {
                                $supName = $supId->name ?? null; $sid = $supId->supplier_id ?? $supId->id ?? null;
                            } else {
                                if (!is_numeric($supId) && !empty($supId)) $supName = (string)$supId; else $sid = $supId;
                            }
                        @endphp
                        <th>{{ $supName ?? (optional(\App\Models\System\Supplier::find($sid))->name ?? 'Supplier ' . ($hidx + 1)) }}</th>
                    @endforeach
                    <th>Yarn Price (USD/Kg)</th>
                    <th>Yarn Value (USD)</th>
                    <th>Remarks</th>
                </tr>
                </thead>
                <tbody>
                @foreach($pivot->rows['yarn'] ?? [] as $i => $r)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $r['yarn_count'] ?? '' }}</td>
                        <td>{{ $r['composition'] ?? '' }}</td>
                        <td>{{ $r['fabric_type'] ?? '' }}</td>
                        <td>{{ isset($r['total_req']) ? number_format($r['total_req'], 3) . ' kg' : '' }}</td>
                        <td>{{ isset($r['use_from_stock']) ? number_format($r['use_from_stock'], 3) . ' kg' : '' }}</td>
                        <td>{{ isset($r['need_to_purchase']) ? number_format($r['need_to_purchase'], 3) . ' kg' : '' }}</td>
                        {{-- Supplier prices per header (match by supplier id) --}}
                        @foreach($pivot->supplier_headers['yarn'] ?? [] as $hidx => $supId)
                            @php
                                if (is_array($supId)) {
                                    $sid = isset($supId['supplier_id']) ? $supId['supplier_id'] : (isset($supId['id']) ? $supId['id'] : null);
                                } else {
                                    $sid = $supId;
                                }
                                $price = '';
                                if (!empty($r['supplier_prices']) && is_array($r['supplier_prices'])) {
                                        foreach ($r['supplier_prices'] as $sp) {
                                            $spSupplier = isset($sp['supplier_id']) ? $sp['supplier_id'] : (isset($sp['mill_id']) ? $sp['mill_id'] : '');
                                            if ($spSupplier == $sid) { $price = number_format(isset($sp['price']) ? $sp['price'] : 0, 2); break; }
                                        }
                                }
                            @endphp
                            <td>{{ $price }}</td>
                        @endforeach
                        <td>{{ isset($r['unit_price']) ? number_format($r['unit_price'], 4) : '' }}</td>
                        <td>{{ number_format($r['row_value'] ?? 0, 2) }}</td>
                        <td>{{ $r['remarks'] ?? '' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mb-3">
            <h4>Woven Rows</h4>
            <table class="table table-sm table-bordered">
                <thead>
                <tr>
                    <th>S/L</th>
                    <th>Style</th>
                    <th>Composition</th>
                    <th>Fabrication</th>
                    <th>Total Req Fabric (Yds)</th>
                    <th>Use From Stock</th>
                    <th>Need to Purchase</th>
                    @foreach($pivot->supplier_headers['woven'] ?? [] as $hidx => $supId)
                        @php
                            $sid = null; $supName = null;
                            if (is_array($supId)) {
                                $supName = $supId['name'] ?? null;
                                $sid = $supId['supplier_id'] ?? $supId['id'] ?? null;
                            } elseif (is_object($supId)) {
                                $supName = $supId->name ?? null; $sid = $supId->supplier_id ?? $supId->id ?? null;
                            } else {
                                if (!is_numeric($supId) && !empty($supId)) $supName = (string)$supId; else $sid = $supId;
                            }
                        @endphp
                        <th>{{ $supName ?? (optional(\App\Models\System\Supplier::find($sid))->name ?? 'Supplier ' . ($hidx + 1)) }}</th>
                    @endforeach
                    <th>Fabric Price (USD/Yd)</th>
                    <th>Fabric Value (USD)</th>
                    <th>Remarks</th>
                </tr>
                </thead>
                <tbody>
                @foreach($pivot->rows['woven'] ?? [] as $i => $r)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $r['style'] ?? '' }}</td>
                        <td>{{ $r['composition'] ?? '' }}</td>
                        <td>{{ $r['fabrication'] ?? '' }}</td>
                        <td>{{ isset($r['total_req']) ? number_format($r['total_req'], 3) . ' yd' : '' }}</td>
                        <td>{{ isset($r['use_from_stock']) ? number_format($r['use_from_stock'], 3) . ' yd' : '' }}</td>
                        <td>{{ isset($r['need_to_purchase']) ? number_format($r['need_to_purchase'], 3) . ' yd' : '' }}</td>
                        @foreach($pivot->supplier_headers['woven'] ?? [] as $hidx => $supId)
                            @php
                                if (is_array($supId)) {
                                    $sid = isset($supId['supplier_id']) ? $supId['supplier_id'] : (isset($supId['id']) ? $supId['id'] : null);
                                } else {
                                    $sid = $supId;
                                }
                                $price = '';
                                if (!empty($r['supplier_prices']) && is_array($r['supplier_prices'])) {
                                    foreach ($r['supplier_prices'] as $sp) {
                                        $spSupplier = isset($sp['supplier_id']) ? $sp['supplier_id'] : (isset($sp['mill_id']) ? $sp['mill_id'] : '');
                                        if ($spSupplier == $sid) { $price = number_format(isset($sp['price']) ? $sp['price'] : 0, 2); break; }
                                    }
                                }
                            @endphp
                            <td>{{ $price }}</td>
                        @endforeach
                        <td>{{ isset($r['unit_price']) ? number_format($r['unit_price'], 4) : '' }}</td>
                        <td>{{ number_format($r['row_value'] ?? 0, 2) }}</td>
                        <td>{{ $r['remarks'] ?? '' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @php
            // Dollar rate and rows from pivot totals (ensure variables exist for the print view)
            $dollarRate = (float) ($pivot->totals['dollar_rate'] ?? 0);
            $knitCostRows = $pivot->totals['knit_cost_rows'] ?? [];
            $dyeCostRows = $pivot->totals['dye_cost_rows'] ?? [];
            $trimCostRows = $pivot->totals['trim_cost_rows'] ?? $pivot->totals['trims_cost_dz'] ?? $pivot->totals['trims_cost'] ?? [];
            $embCostRows = $pivot->totals['emb_cost_rows'] ?? $pivot->totals['emb_cost_dz'] ?? [];
            // Compute fabricSummaryYarn ahead of the Knitting & Dyeing section.
            $fabricSummaryYarn = [];
            foreach ($pivot->rows['yarn'] ?? [] as $r) {
                $key = ($r['fabric_type'] ?? '') . '||' . ($r['fabrication'] ?? ($r['fabric_type'] ?? ''));
                if (!isset($fabricSummaryYarn[$key])) {
                    $fabricSummaryYarn[$key] = ['fabric_type' => $r['fabric_type'] ?? '', 'fabrication' => $r['fabrication'] ?? '', 'qty_kg' => 0];
                }
                $fabricSummaryYarn[$key]['qty_kg'] += (float) ($r['total_req'] ?? ($r['need_to_purchase'] ?? 0));
            }
            $fabricSummaryYarn = array_values($fabricSummaryYarn);
            // Ensure styleSummary variable is available for accessories table
            $styleSummary = $pivot->totals['style_summary'] ?? [];
            // Convert numeric styles to associative arrays if stored as objects
            if (is_object($styleSummary)) $styleSummary = (array) $styleSummary; 
        @endphp
        <div class="mb-3">
            <h4>Knitting & Dyeing Cost</h4>
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fabric Type</th>
                        <th>Fabrication</th>
                        <th>Qty (Kg)</th>
                        <th>Knitting Cost (BDT/Dz)</th>
                        <th>Knitting Cost (USD)</th>
                        <th>Dyeing Cost (BDT/Dz)</th>
                        <th>Dyeing Cost (USD)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $tk = 0; $td = 0; @endphp
                    @foreach($fabricSummaryYarn as $idx => $g)
                        @php
                            $qtyKg = (float) ($g['qty_kg'] ?? 0);
                            $kBdt = isset($pivot->totals['knit_cost_rows'][$idx]) ? (float)$pivot->totals['knit_cost_rows'][$idx] : 0;
                            $dBdt = isset($pivot->totals['dye_cost_rows'][$idx]) ? (float)$pivot->totals['dye_cost_rows'][$idx] : 0;
                            $kUsd = ($dollarRate > 0) ? ($qtyKg * $kBdt) / $dollarRate : 0;
                            $dUsd = ($dollarRate > 0) ? ($qtyKg * $dBdt) / $dollarRate : 0;
                            $tk += $kUsd; $td += $dUsd;
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $g['fabric_type'] ?? '' }}</td>
                            <td>{{ $g['fabrication'] ?? '' }}</td>
                            <td>{{ number_format($qtyKg, 2) }} kg</td>
                            <td>{{ number_format($kBdt, 2) }}</td>
                            <td>${{ number_format($kUsd, 2) }}</td>
                            <td>{{ number_format($dBdt, 2) }}</td>
                            <td>${{ number_format($dUsd, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="fw-bold">
                        <td colspan="5" class="text-end">Total</td>
                        <td>${{ number_format($tk, 2) }}</td>
                        <td></td>
                        <td>${{ number_format($td, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mb-3">
            <h4>Accessories &amp; Embellishment Cost</h4>
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Style</th>
                        <th>Order Qty (Pcs)</th>
                        <th>Qty/Dz</th>
                        <th>Trims Cost/Dz</th>
                        <th>Trims Cost (USD)</th>
                        <th>Embellishment Cost/Dz</th>
                        <th>Embellishment Cost (USD)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $tAcc = 0; $tEmb = 0; @endphp
                    @foreach($styleSummary as $idx => $s)
                        @php
                            $orderQty = (int) ($s['order_qty'] ?? 0);
                            $qtyDz = $orderQty / 12.0;
                            $tDz = isset($pivot->totals['trim_cost_rows'][$idx]) ? (float)$pivot->totals['trim_cost_rows'][$idx] : 0;
                            $eDz = isset($pivot->totals['emb_cost_rows'][$idx]) ? (float)$pivot->totals['emb_cost_rows'][$idx] : 0;
                            $tVal = ($pivot->totals['accessories_currency'] ?? 'USD') === 'BDT' && $dollarRate > 0 ? ($qtyDz * $tDz) / $dollarRate : ($qtyDz * $tDz);
                            $eVal = ($pivot->totals['accessories_currency'] ?? 'USD') === 'BDT' && $dollarRate > 0 ? ($qtyDz * $eDz) / $dollarRate : ($qtyDz * $eDz);
                            $tAcc += $tVal; $tEmb += $eVal;
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $s['style'] ?? '' }}</td>
                            <td>{{ number_format($orderQty) }}</td>
                            <td>{{ number_format($qtyDz, 2) }}</td>
                            <td>{{ number_format($tDz, 2) }}</td>
                            <td>${{ number_format($tVal, 2) }}</td>
                            <td>{{ number_format($eDz, 2) }}</td>
                            <td>${{ number_format($eVal, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="fw-bold">
                        <td colspan="5" class="text-end">Total</td>
                        <td>${{ number_format($tAcc, 2) }}</td>
                        <td></td>
                        <td>${{ number_format($tEmb, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mb-3">
            <h5>Totals</h5>
            @php
                // Reconstruct groups required to compute knit/dye and accessories totals
                $fabricSummaryYarn = [];
                foreach ($pivot->rows['yarn'] ?? [] as $r) {
                    $key = ($r['fabric_type'] ?? '') . '||' . ($r['fabrication'] ?? ($r['fabric_type'] ?? ''));
                    if (!isset($fabricSummaryYarn[$key])) {
                        $fabricSummaryYarn[$key] = ['fabric_type' => $r['fabric_type'] ?? '', 'fabrication' => $r['fabrication'] ?? '', 'qty_kg' => 0];
                    }
                    $fabricSummaryYarn[$key]['qty_kg'] += (float) ($r['total_req'] ?? ($r['need_to_purchase'] ?? 0));
                }
                $fabricSummaryYarn = array_values($fabricSummaryYarn);

                // Style summary for accessories/embellishment – prefer totals-style_summary if stored in snapshot
                $styleSummary = $pivot->totals['style_summary'] ?? [];

                // Prefer stored totals if present; otherwise compute from per-row arrays
                $dollarRate = (float) ($pivot->totals['dollar_rate'] ?? 0);
                $knitUsdTotal = $pivot->totals['knit_total'] ?? 0;
                $dyeUsdTotal  = $pivot->totals['dye_total']  ?? 0;
                if (empty($knitUsdTotal) && (is_array($pivot->totals['knit_cost_rows'] ?? []) || is_array($pivot->totals['dye_cost_rows'] ?? []))) {
                    $knitUsdTotal = 0; $dyeUsdTotal = 0;
                    $knitRows = $pivot->totals['knit_cost_rows'] ?? [];
                    $dyeRows = $pivot->totals['dye_cost_rows'] ?? [];
                    foreach ($fabricSummaryYarn as $i => $g) {
                        $qtyKg = (float) ($g['qty_kg'] ?? 0);
                        $kBdt = isset($knitRows[$i]) ? (float) $knitRows[$i] : 0;
                        $dBdt = isset($dyeRows[$i]) ? (float) $dyeRows[$i] : 0;
                        if ($dollarRate > 0) {
                            $knitUsdTotal += ($qtyKg * $kBdt) / $dollarRate;
                            $dyeUsdTotal  += ($qtyKg * $dBdt) / $dollarRate;
                        }
                    }
                }

                // Accessories/emb totals
                $trimRows = $pivot->totals['trim_cost_rows'] ?? [];
                $embRows = $pivot->totals['emb_cost_rows'] ?? [];
                $accUsdTotal = $pivot->totals['accessories_total'] ?? 0;
                $embUsdTotal = $pivot->totals['embellishment_total'] ?? 0;
                if (empty($accUsdTotal) || empty($embUsdTotal)) {
                    $accUsdTotal = 0; $embUsdTotal = 0;
                    foreach ($styleSummary as $i => $s) {
                        $qtyPcs = (int) ($s['order_qty'] ?? 0);
                        $qtyDz = $qtyPcs / 12.0;
                        $trimDz = isset($trimRows[$i]) ? (float) $trimRows[$i] : 0;
                        $embDz  = isset($embRows[$i]) ? (float) $embRows[$i] : 0;
                        $accCurrency = ($pivot->totals['accessories_currency'] ?? 'USD');
                        if ($accCurrency === 'BDT' && $dollarRate > 0) {
                            $accUsdTotal += ($qtyDz * $trimDz) / $dollarRate;
                            $embUsdTotal += ($qtyDz * $embDz)  / $dollarRate;
                        } else {
                            $accUsdTotal += ($qtyDz * $trimDz);
                            $embUsdTotal += ($qtyDz * $embDz);
                        }
                    }
                }

                // Use overrides if present
                $overrides = $pivot->totals['overrides'] ?? [];
                $knitDisplay = isset($overrides['knit_cost_override']) ? (float) $overrides['knit_cost_override'] : $knitUsdTotal;
                $dyeDisplay  = isset($overrides['dye_cost_override'])  ? (float) $overrides['dye_cost_override']  : $dyeUsdTotal;
                $accDisplay  = isset($overrides['acc_cost_override'])  ? (float) $overrides['acc_cost_override']  : $accUsdTotal;
                $embDisplay  = isset($overrides['emb_cost_override'])  ? (float) $overrides['emb_cost_override']  : $embUsdTotal;
                // Calculate fallback fabric totals by summing row_value if totals are missing
                $rowValueYarn = 0; $rowValueWoven = 0;
                foreach ($pivot->rows['yarn'] ?? [] as $r) { $rowValueYarn += (float) ($r['row_value'] ?? 0); }
                foreach ($pivot->rows['woven'] ?? [] as $r) { $rowValueWoven += (float) ($r['row_value'] ?? 0); }
                $totalFobSaved = (float) ($pivot->totals['total_fob'] ?? 0);
                $yarnCostSaved = (float) ($pivot->totals['yarn_cost'] ?? $rowValueYarn);
                $wovenCostSaved = (float) ($pivot->totals['woven_cost'] ?? $rowValueWoven);
                $totalFabricCostSaved = (float) ($yarnCostSaved + $wovenCostSaved + $knitDisplay + $dyeDisplay);
                $othersFallback = ($pivot->totals['cm_others'] ?? (($totalFobSaved > 0) ? max(0, $totalFobSaved - $totalFabricCostSaved - $accDisplay - $embDisplay) : 0));
                $others  = (isset($pivot->totals['others']) && (float)$pivot->totals['others'] != 0) ? (float)$pivot->totals['others'] : $othersFallback;
                // If total_fob is not saved, compute it from available components as best effort
                $computedTotalFob = $totalFobSaved ?: ($totalFabricCostSaved + $accUsdTotal + $embUsdTotal + $others);
            @endphp
            <ul>
                <li>Yarn Cost: ${{ number_format($pivot->totals['yarn_cost'] ?? 0, 2) }}</li>
                <li>Knitting Cost: ${{ number_format($knitDisplay, 2) }}</li>
                <li>Dyeing &amp; Finishing Cost: ${{ number_format($dyeDisplay, 2) }}</li>
                <li>Woven Fabric Cost: ${{ number_format($pivot->totals['woven_cost'] ?? 0, 2) }}</li>
                <li>Accessories Cost: ${{ number_format($accDisplay, 2) }}</li>
                <li>Embellishment Cost: ${{ number_format($embDisplay, 2) }}</li>
                <li>CM, Utilities, Rent &amp; Others Cost: ${{ number_format((float) $others, 2) }}</li>
                @php $isTotalFobStored = isset($pivot->totals['total_fob']) && (float)$pivot->totals['total_fob'] > 0; @endphp
                <li>Total FOB: ${{ number_format($pivot->totals['total_fob'] ?? $computedTotalFob, 2) }} @if(!$isTotalFobStored) <small class="text-muted">(computed)</small> @endif</li>
                <li>Dollar Rate (BDT): {{ $pivot->totals['dollar_rate'] ?? '' }}</li>
                <li>Accessories Currency: {{ $pivot->totals['accessories_currency'] ?? 'USD' }}</li>
                {{-- Extra: show computed knitting/dye/acc totals arrays values to reflect snapshot rows per index for review --}}
                @if(is_array($pivot->totals['knit_cost_rows'] ?? null) || is_array($pivot->totals['dye_cost_rows'] ?? null))
                    <li>Knitting Cost by Fabric Row: [@foreach($pivot->totals['knit_cost_rows'] ?? [] as $kr){{ number_format($kr, 2) }}, @endforeach]</li>
                    <li>Dyeing Cost by Fabric Row: [@foreach($pivot->totals['dye_cost_rows'] ?? [] as $dr){{ number_format($dr, 2) }}, @endforeach]</li>
                @endif
                @if(is_array($pivot->totals['trim_cost_rows'] ?? null) || is_array($pivot->totals['emb_cost_rows'] ?? null))
                    <li>Accessories (Trims) Cost by Style Row: [@foreach($pivot->totals['trim_cost_rows'] ?? [] as $tr){{ number_format($tr, 2) }}, @endforeach]</li>
                    <li>Embellishment Cost by Style Row: [@foreach($pivot->totals['emb_cost_rows'] ?? [] as $er){{ number_format($er, 2) }}, @endforeach]</li>
                @endif
            </ul>
        </div>
    </div>
@endsection
