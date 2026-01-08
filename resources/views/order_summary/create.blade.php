@extends('layouts.vertical', ['title' => 'Order Summary - Create'])

@section('content')


    @include('layouts.partials.page-title', [
        'subtitle' => 'Merchandising',
        'title' => 'Create Garments Order Marketing Summary & Tracking'
    ])



    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex gap-2">
            <button id="btnAddRow" class="btn btn-success btn-sm">
                <i class="mdi mdi-plus"></i> Add Row
            </button>
            <button id="btnSaveRows" class="btn btn-primary btn-sm">
                <i class="mdi mdi-content-save"></i> Save
            </button>
            <a href="{{ route('order-summary.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="mdi mdi-arrow-left"></i> Back to list
            </a>
        </div>
        <small class="text-muted">Tip: Excel থেকে কপি করে এক row এ paste করতে পারবেন (cell by cell).</small>
    </div>

    <div class="os-entry-page">
    <div class="os-entry-wrap">
        <table class="os-entry-table" id="orderSummaryEntryTable">
            <thead>
                <tr id="osEntryGroupRow">
                    <th class="os-group" style="width:60px;min-width:60px;">Group</th>
                </tr>
                <tr id="osEntryHeaderRow">
                    <th class="os-col" style="width:60px;min-width:60px;">S/L</th>
                </tr>
            </thead>
            <tbody id="osEntryBody"></tbody>
        </table>
    </div>
</div>


@endsection

@push('css')
    @vite(['public/plugins/select2/select2.min.css', 'public/plugins/select2/select2-bootstrap-5-theme.min.css', 'node_modules/flatpickr/dist/flatpickr.min.css'])
    <style>
        .os-grid-table .input-group-text{font-size:12px; padding:2px 6px;}
        .os-grid-table .form-control{font-size:12px;}

        /* Custom styling for all input fields */
        .os-entry-table input, .os-entry-table select {
            width: 140px;
            min-width: 140px;
            border: 1px solid #e5e7eb;
            border-radius: 1px;
            padding: 2px 6px;
            font-size: 12px; /* Smaller font size */
            height: 22px; /* Smaller height */
            line-height: 1.2;
        }

        .os-entry-table input:focus, .os-entry-table select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
        }

        .os-entry-table select {
            cursor: pointer;
            background-color: white;
        }

        .os-entry-table input[disabled] {
            background-color: #f3f4f6;
            color: #6b7280;
        }

        /* Serial number column width - more specific */
        .os-entry-table tbody td:first-child,
        .os-entry-table thead th:first-child {
            width: 60px !important;
            min-width: 60px !important;
            max-width: 60px !important;
            text-align: center;
        }

        .os-entry-table tbody tr td:first-child {
            font-weight: 600;
            background-color: #f8fafc;
        }

        /* Force table layout to respect column widths */
        .os-entry-table {
            table-layout: fixed !important;
            border-collapse: collapse;
            width: max-content;
            min-width: 100%;
        }

        /* Grid area fills remaining height so horizontal scrollbar sits at the bottom */
        .os-entry-page { display: flex; flex-direction: column; height: calc(100vh - 170px); }
        .os-entry-wrap { flex: 1; overflow: auto; border: 1px solid #e5e7eb; border-radius: 8px; background: #fff; }
        .os-entry-table { border-collapse: collapse; width: max-content; min-width: 100%; }
        .os-entry-table th, .os-entry-table td { border: 1px solid #e5e7eb; padding: 6px; vertical-align: top; }
        /* two sticky header rows: group (top) + columns (below) */
        .os-entry-table th.os-group { position: sticky; top: 0; z-index: 4; background: #eef2ff; font-weight: 700; text-align: center; white-space: nowrap; }
        .os-entry-table th.os-col { position: sticky; top: 34px; z-index: 3; background: #f8fafc; font-weight: 600; white-space: nowrap; }
        .os-entry-table td { background: #fff; }
        .os-entry-table input, .os-entry-table select { width: 140px; min-width: 140px; }
        .os-entry-table .w-220 { width: 220px; min-width: 220px; }
        .os-entry-table .w-160 { width: 160px; min-width: 160px; }
        .os-entry-table .w-120 { width: 120px; min-width: 120px; }
        .os-entry-table .w-90 { width: 90px; min-width: 90px; }

        /* Serial number column - FORCE 60px width with higher specificity */
        .os-entry-table thead tr th:first-child,
        .os-entry-table tbody tr td:first-child {
            width: 60px !important;
            min-width: 60px !important;
            max-width: 60px !important;
            padding: 6px 4px !important;
            text-align: center !important;
            overflow: hidden !important;
        }

        .os-entry-table tbody tr td:first-child {
            font-weight: 600 !important;
            background-color: #f8fafc !important;
        }

        /* Ensure first group header is also 60px */
        .os-entry-table thead tr:first-child th:first-child {
            width: 60px !important;
            min-width: 60px !important;
            max-width: 60px !important;
        }

        /* Flatpickr Smaller Calendar Styles */
        .flatpickr-calendar {
            font-size: 11px !important;
            width: 250px !important;
        }
        .flatpickr-calendar .flatpickr-months {
            height: 35px !important;
        }
        .flatpickr-calendar .flatpickr-month {
            height: 35px !important;
        }
        .flatpickr-calendar .flatpickr-current-month {
            font-size: 12px !important;
            height: 35px !important;
            line-height: 35px !important;
        }
        .flatpickr-calendar .flatpickr-current-month select {
            font-size: 11px !important;
        }
        .flatpickr-calendar .flatpickr-weekdays {
            height: 25px !important;
        }
        .flatpickr-calendar .flatpickr-weekday {
            font-size: 10px !important;
            height: 25px !important;
            line-height: 25px !important;
        }
        .flatpickr-calendar .flatpickr-days {
            width: 250px !important;
        }
        .flatpickr-calendar .flatpickr-day {
            height: 28px !important;
            line-height: 28px !important;
            max-width: 32px !important;
            width: 32px !important;
            font-size: 11px !important;
        }
        .flatpickr-calendar .flatpickr-prev-month,
        .flatpickr-calendar .flatpickr-next-month {
            width: 20px !important;
            height: 20px !important;
            top: 7px !important;
        }
        .flatpickr-calendar .flatpickr-prev-month svg,
        .flatpickr-calendar .flatpickr-next-month svg {
            width: 12px !important;
            height: 12px !important;
        }
    </style>


@endpush
@push('js')
    <script>
        window.__ORDER_SUMMARY_CONFIG__ = @json($config);
        window.__ORDER_SUMMARY_COLUMN_PERM__ = @json($columnPerm);
        window.__ORDER_SUMMARY_DROPDOWN_URL__ = "{{ route('order-summary.test-dropdown') }}";
    </script>

    @vite(['public/plugins/select2/select2.min.js'])
    @vite(['public/js/select2-config.js', 'resources/js/pages/order-summary-create.js'])

@endpush
