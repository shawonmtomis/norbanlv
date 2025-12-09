@php
    $pageTitle = 'Knit/Woven Requisition Print';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $pageTitle }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { color: black; background-color: white !important; }
        .compact-table th, .compact-table td { padding: 0.25rem !important; font-size: 0.8rem; color: black !important; }
        .compact-table th { text-align: center !important; vertical-align: middle !important; }
        .table-bordered { border-collapse: collapse; }
        .table-bordered th, .table-bordered td { border: 1px solid black !important; }
        .summary-total-box { border: 1px solid #999; background-color: #dbe7f9; font-size: 0.75rem; font-weight: 600; padding: 4px 8px; display: inline-block; white-space: nowrap; border-radius: 3px; }
        .summary-row { overflow-x: auto; -webkit-overflow-scrolling: touch; padding: 6px 0; }
        .report-header { width: 100%; background-color: #ffe5b4; padding: 8px 0; border: 1px solid #999999ff; }
        .report-header h4 { font-weight: bold; color: #000; text-transform: uppercase; font-size: 1.7rem; }
        .table thead tr, .table thead th, .table > :not(caption) > * > th { background-color: #f3b838ff !important; color: #000 !important; }
        .style-header { background-color: #f0f4ff; font-weight: bold; color: blue; }
        .style-header td { color: blue !important; font-weight: bold; }
        .style-cell { color: blue; font-weight: 600; }
        @media print {
            body { font-size: 18px; }
            .table-responsive { overflow-x: visible !important; }
            .table-responsive table { width: 100% !important; }
            .d-print-none { display: none !important; }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <br><br><br>
    <div class="row align-items-center mb-2">
        <div class="report-header text-center mb-3">
            <h4 class="m-0">
                KNIT/WOVEN REQUISITION OF BUYER: {{ $buyerName ?? '' }} | BRAND: {{ $brandName ?? '' }}
            </h4>
        </div>

        {{-- Summary boxes --}}
        @php
            $orderQtyShown = ($totalOrderQty ?? 0) > 0;
            $sampleKnitShown = round(($totalSampleYarnKnit ?? 0), 2) > 0;
            $sampleWovenShown = round(($totalSampleYarnWoven ?? 0), 2) > 0;
            $bulkKnitShown = round(($totalBulkYarnKnit ?? 0), 2) > 0;
            $bulkWovenShown = round(($totalBulkYarnWoven ?? 0), 2) > 0;
            $reqKnitShown = round(($totalReqYarnKnit ?? 0), 2) > 0;
            $reqWovenShown = round(($totalReqYarnWoven ?? 0), 2) > 0;
            $showSummary = ($orderQtyShown || $sampleKnitShown || $sampleWovenShown || $bulkKnitShown || $bulkWovenShown || $reqKnitShown || $reqWovenShown);
        @endphp

        @if($showSummary)
            <div class="col-12">
                <div class="d-flex flex-nowrap justify-content-center gap-2 overflow-auto summary-row">
                    @if($orderQtyShown)
                        <div class="summary-total-box px-2">TTL Order Qty : {{ number_format($totalOrderQty) }} Pcs</div>
                    @endif
                    @if($sampleKnitShown)
                        <div class="summary-total-box px-2">TTL Sample Yarn : {{ number_format($totalSampleYarnKnit, 2) }} Kg</div>
                    @endif
                    @if($sampleWovenShown)
                        <div class="summary-total-box px-2">TTL Sample Woven Fabric : {{ number_format($totalSampleYarnWoven, 2) }} Yds</div>
                    @endif
                    @if($bulkKnitShown)
                        <div class="summary-total-box px-2">TTL Bulk Yarn : {{ number_format($totalBulkYarnKnit, 2) }} Kg</div>
                    @endif
                    @if($bulkWovenShown)
                        <div class="summary-total-box px-2">TTL Bulk Fabric : {{ number_format($totalBulkYarnWoven, 2) }} Yds</div>
                    @endif
                    @if($reqKnitShown)
                        <div class="summary-total-box px-2">TTL Req Yarn : {{ number_format($totalReqYarnKnit, 2) }} Kg</div>
                    @endif
                    @if($reqWovenShown)
                        <div class="summary-total-box px-2">TTL Req Woven Fabric : {{ number_format($totalReqYarnWoven, 2) }} Yds</div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Table --}}
    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
                <table class="table table-bordered compact-table mb-0">
                    <thead>
                        <tr>
                            @foreach($columnsToShow as $column)
                                <th>{{ $column['name'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groupedRequisitions as $style => $styleGroup)
                            <tr class="style-header">
                                <td colspan="{{ count($columnsToShow) }}">STYLE: {{ $style }}</td>
                            </tr>

                            @foreach($styleGroup as $index => $req)
                                <tr>
                                    @foreach($columnsToShow as $column)
                                        <td>
                                            @switch($column['key'])
                                                @case('sl')
                                                    {{ $req->sl }}
                                                    @break
                                                @case('factory')
                                                    {{ optional($req->factory)->name }}
                                                    @break
                                                @case('buyer')
                                                    {{ optional($req->buyer)->name }}
                                                    @break
                                                @case('brand')
                                                    {{ optional($req->brand)->name }}
                                                    @break
                                                @case('season')
                                                    {{ optional($req->season)->name }}
                                                    @break
                                                @case('style')
                                                    {{ $req->style }}
                                                    @break
                                                @case('item')
                                                    {{ optional($req->item)->name }}
                                                    @break
                                                @case('dept')
                                                    {{ optional($req->dept)->name }}
                                                    @break
                                                @case('cad_image')
                                                    @if($req->cad_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($req->cad_image))
                                                        <img src="{{ asset('storage/' . $req->cad_image) }}" width="40" height="40" class="mx-auto d-block" alt="Artwork">
                                                    @elseif($req->cad_image)
                                                        CAD Image
                                                    @else
                                                        -
                                                    @endif
                                                    @break
                                                @case('delivery_date')
                                                    {{ $req->delivery_date ? \Carbon\Carbon::parse($req->delivery_date)->format('d-m-Y') : '' }}
                                                    @break
                                                @case('order_booking_date')
                                                    {{ $req->order_booking_date ? \Carbon\Carbon::parse($req->order_booking_date)->format('d-m-Y') : '' }}
                                                    @break
                                                @case('po_wise_rfi_sd_date')
                                                    {{ $req->po_wise_rfi_sd_date ? \Carbon\Carbon::parse($req->po_wise_rfi_sd_date)->format('d-m-Y') : '' }}
                                                    @break
                                                @case('yarn_booking_date')
                                                    {{ $req->yarn_booking_date ? \Carbon\Carbon::parse($req->yarn_booking_date)->format('d-m-Y') : '' }}
                                                    @break
                                                @case('order_qty')
                                                    {{ number_format((float) $req->order_qty) }}
                                                    @break
                                                @case('cutting_percentage')
                                                    {{ isset($req->cutting_percentage) ? number_format((float) $req->cutting_percentage, 2) . '%' : '' }}
                                                    @break
                                                @case('cad_consumption')
                                                    @if(isset($req->cad_consumption))
                                                        @if(isset($req->entry_type) && $req->entry_type === 'woven')
                                                            {{ number_format((float) $req->cad_consumption, 3) . ' Yds' }}
                                                        @else
                                                            {{ number_format((float) $req->cad_consumption, 3) . ' Kg' }}
                                                        @endif
                                                    @endif
                                                    @break
                                                @case('process_loss_percentage')
                                                    {{ isset($req->process_loss_percentage) ? number_format((float) $req->process_loss_percentage, 2) . '%' : '' }}
                                                    @break
                                                @case('cad_with_process_loss')
                                                    @if(isset($req->cad_with_process_loss))
                                                        @if(isset($req->entry_type) && $req->entry_type === 'woven')
                                                            {{ number_format((float) $req->cad_with_process_loss, 3) . ' Yds' }}
                                                        @else
                                                            {{ number_format((float) $req->cad_with_process_loss, 3) . ' Kg' }}
                                                        @endif
                                                    @endif
                                                    @break
                                                @case('feeding_percentage')
                                                    {{ isset($req->feeding_percentage) ? number_format((float) $req->feeding_percentage, 2) . '%' : '' }}
                                                    @break
                                                @case('sample_yarn')
                                                    @if(isset($req->sample_yarn))
                                                        @if(isset($req->entry_type) && $req->entry_type === 'woven')
                                                            {{ number_format((float) $req->sample_yarn, 2) . ' Yds' }}
                                                        @else
                                                            {{ number_format((float) $req->sample_yarn, 2) . ' Kg' }}
                                                        @endif
                                                    @endif
                                                    @break
                                                @case('bulk_yarn')
                                                    @if(isset($req->bulk_yarn))
                                                        @if(isset($req->entry_type) && $req->entry_type === 'woven')
                                                            {{ number_format((float) $req->bulk_yarn, 2) . ' Yds' }}
                                                        @else
                                                            {{ number_format((float) $req->bulk_yarn, 2) . ' Kg' }}
                                                        @endif
                                                    @endif
                                                    @break
                                                @case('total_req_yarn')
                                                    @if(isset($req->total_req_yarn))
                                                        @if(isset($req->entry_type) && $req->entry_type === 'woven')
                                                            {{ number_format((float) $req->total_req_yarn, 2) . ' Yds' }}
                                                        @else
                                                            {{ number_format((float) $req->total_req_yarn, 2) . ' Kg' }}
                                                        @endif
                                                    @endif
                                                    @break
                                                @case('fob_price')
                                                    {{ isset($req->fob_price) ? number_format((float) $req->fob_price, 4) : '' }}
                                                    @break
                                                @case('fob_value')
                                                    {{ isset($req->fob_value) ? number_format((float) $req->fob_value, 2) : '' }}
                                                    @break
                                                @case('created_at')
                                                    {{ $req->created_at ? $req->created_at->format('d-m-Y') : '' }}
                                                    @break
                                                @case('entry_type')
                                                    {{ ucfirst($req->entry_type) }}
                                                    @break
                                                @case('gsm')
                                                    {{ optional($req->gsm)->name ?? '' }}
                                                    @break
                                                @case('quantity_pcs')
                                                    {{ number_format((float) $req->quantity_pcs) }}
                                                    @break
                                                @case('qty_with_percentage')
                                                    {{ isset($req->qty_with_percentage) ? number_format((float) $req->qty_with_percentage, 3) : '' }}
                                                    @break
                                                @case('greige_fabric')
                                                    @if(isset($req->greige_fabric))
                                                        @if(isset($req->entry_type) && $req->entry_type === 'woven')
                                                            {{ number_format((float) $req->greige_fabric, 3) . ' Yds' }}
                                                        @else
                                                            {{ number_format((float) $req->greige_fabric, 3) . ' Kg' }}
                                                        @endif
                                                    @endif
                                                    @break
                                                @case('stock_yarn')
                                                    @if(isset($req->stock_yarn))
                                                        @if(isset($req->entry_type) && $req->entry_type === 'woven')
                                                            {{ number_format((float) $req->stock_yarn, 3) . ' Yds' }}
                                                        @else
                                                            {{ number_format((float) $req->stock_yarn, 3) . ' Kg' }}
                                                        @endif
                                                    @endif
                                                    @break
                                                @case('no_of_style')
                                                    {{ $req->no_of_style }}
                                                    @break
                                                @default
                                                    {{ $req->{$column['field']} ?? '' }}
                                            @endswitch
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Print / Back buttons --}}
    <div class="row d-print-none mt-3">
        <div class="col-12 text-start">
            <div class="mb-2">
                <button onclick="window.print()" class="btn btn-primary btn-sm me-2">
                    <i class="ti ti-printer me-1"></i> Print
                </button>
                <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">Back</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
