@extends('layouts.vertical', ['title' => 'Audit Report'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Audit Report'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-clipboard-check me-2"></i>{{ $audit->name }} - Report
                        </h4>
                        <div class="d-flex gap-2">
                            <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                                <i class="ti ti-printer me-1"></i> Print Report
                            </button>
                            <a href="{{ route('audits.show', $audit) }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-left me-1"></i> Back to Audit
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Detailed Asset Report -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Asset Code</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Condition</th>
                                    <th>Original Location</th>
                                    <th>Found Location</th>
                                    <th>Checked By</th>
                                    <th>Checked At</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tbody>
                                @foreach($audit->items as $item)
                                    <tr class="{{ $item->is_missing ? 'table-danger' : ($item->condition === 'poor' ? 'table-warning' : '') }}">
                                        <td>
                                            <code>{{ $item->asset->asset_tag ?? 'N/A' }}</code>
                                        </td>
                                        <td>{{ $item->asset->name ?? 'N/A' }}</td>
                                        <td>{{ optional($item->asset->type)->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($item->is_missing)
                                                <span class="badge bg-danger">Missing</span>
                                            @elseif($item->checked_at)
                                                <span class="badge bg-success">Found</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->condition)
                                                @php
                                                    $conditionColors = [
                                                        'new' => 'success',
                                                        'good' => 'success', 
                                                        'fair' => 'warning',
                                                        'poor' => 'danger'
                                                    ];
                                                @endphp
                                                <span class="badge bg-{{ $conditionColors[$item->condition] ?? 'secondary' }}">
                                                    {{ ucfirst($item->condition) }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->asset->location->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($item->found_location_text)
                                                <span class="badge bg-info">{{ $item->found_location_text }}</span>
                                            @elseif($item->current_location)
                                                <span class="badge bg-secondary">{{ $item->current_location }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ optional($item->checkedBy)->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($item->checked_at)
                                                {{ $item->checked_at->format('M d, Y H:i') }}
                                            @else
                                                <span class="text-muted">Not checked</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->notes)
                                                <span data-bs-toggle="tooltip" title="{{ $item->notes }}">
                                                    {{ Str::limit($item->notes, 30) }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush
@endsection