@extends('layouts.vertical', ['title' => 'Finalized Pivots'])

@section('content')

<style>
    .btn-xxs {
        padding: 2px 6px !important;
        font-size: 11px !important;
        line-height: 1.1 !important;
        border-radius: 3px !important;
    }
</style>

@include('layouts.partials.page-title', ['subtitle' => 'Finalized Pivots', 'title' => 'Finalized Pivot Snapshots'])

<div class="row justify-content-center">
    <div class="col-xxl-12">
        <div class="card shadow">
            <div class="card-body p-2">

                <!-- Top Right Buttons -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div></div>

                    @if(auth()->check() && (auth()->user()->hasRole(['Super Admin','Admin']) || auth()->user()->hasPermission('knit-woven-requisitions.delete')))
                        @php $showDeleted = request()->get('show_deleted'); @endphp

                        <div class="d-flex gap-2">

                            <a href="{{ request()->fullUrlWithQuery(['show_deleted' => $showDeleted ? 0 : 1]) }}"
                               class="btn btn-xxs btn-outline-secondary">
                                {{ $showDeleted ? 'Hide Deleted' : 'Show Deleted' }}
                            </a>

                            <a href="{{ route('requisitions.knit-woven.pivot.finalized.trash') }}"
                               class="btn btn-xxs btn-outline-danger">
                                Trash
                            </a>

                        </div>
                    @endif
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Finalized By</th>
                                <th>Finalized At</th>
                                <th>Status</th>
                                <th>Approved By</th>
                                <th>Approved At</th>
                                <th>Yarn Cost</th>
                                <th>Woven Cost</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pivots as $pivot)
                                <tr>
                                    <td>{{ $pivot->id }}</td>
                                    <td>
                                        @php
                                            $displayName = $pivot->name;
                                            if (!$displayName) {
                                                $firstBuyerId = null;
                                                if (isset($pivot->filters['buyer_id'])) {
                                                    $bid = $pivot->filters['buyer_id'];
                                                    if (is_array($bid)) $firstBuyerId = $bid[0] ?? null; else $firstBuyerId = $bid;
                                                }
                                                $buyerName = isset($buyers) && $firstBuyerId ? ($buyers->get($firstBuyerId) ?? null) : null;
                                                $datePart = $pivot->finalized_at ? $pivot->finalized_at->format('j/n/Y') : now()->format('j/n/Y');
                                                $displayName = 'Pre-Budget' . ($buyerName ? ('-' . $buyerName) : '') . '-' . $datePart;
                                            }
                                        @endphp
                                        {{ $displayName ?? 'No name' }}
                                    </td>
                                    <td>{{ $pivot->user ? $pivot->user->name : 'N/A' }}</td>
                                    <td>{{ $pivot->finalized_at ? $pivot->finalized_at->toDateTimeString() : '-' }}</td>

                                    <!-- ===================== STATUS WITH COLOR ===================== -->
                                    <td>
                                        @php
                                            $status = strtolower($pivot->status ?? 'pending');

                                            $color = match($status) {
                                                'approved' => 'green',
                                                'pending'  => 'orange',
                                                'rejected' => 'red',
                                                default    => 'gray',
                                            };
                                        @endphp

                                        <span style="color: {{ $color }}; font-weight: bold; text-transform: capitalize;">
                                            {{ $status }}
                                        </span>
                                    </td>
                                    <!-- =========================================================== -->

                                    <td>{{ $pivot->approved_by ? optional($pivot->approvedBy)->name : '-' }}</td>
                                    <td>{{ $pivot->approved_at ? $pivot->approved_at->toDateTimeString() : '-' }}</td>
                                    <td>${{ number_format($pivot->totals['yarn_cost'] ?? 0, 2) }}</td>
                                    <td>${{ number_format($pivot->totals['woven_cost'] ?? 0, 2) }}</td>

                                    <td>
                                        <a href="{{ route('requisitions.knit-woven.pivot.finalized.show', $pivot) }}"
                                           class="btn btn-xxs btn-primary">View</a>

                                        <a href="{{ route('requisitions.knit-woven.pivot', ['load_snapshot' => $pivot->id]) }}"
                                           class="btn btn-xxs btn-warning ms-1">Load</a>

                                        <a href="{{ route('requisitions.knit-woven.pivot.finalized.print', $pivot) }}"
                                           class="btn btn-xxs btn-outline-secondary ms-1" target="_blank">Print</a>

                                        @can('approve', App\Models\RequisitionPivot::class)
                                            @if($pivot->status !== 'approved')
                                                <form method="POST"
                                                      action="{{ route('requisitions.knit-woven.pivot.finalized.approve', $pivot) }}"
                                                      style="display:inline">
                                                    @csrf
                                                    <button class="btn btn-xxs btn-success ms-1">Approve</button>
                                                </form>
                                            @endif
                                        @endcan

                                        @php
                                            $canDeleteFallback = auth()->check() &&
                                                (auth()->user()->hasRole(['Super Admin', 'Admin']) ||
                                                auth()->user()->hasPermission('knit-woven-requisitions.delete') ||
                                                auth()->user()->can('delete', $pivot));
                                        @endphp

                                        @if($pivot->trashed())
                                            @php
                                                $canRestore = auth()->check() &&
                                                    (auth()->user()->hasRole(['Super Admin','Admin']) ||
                                                    auth()->user()->hasPermission('knit-woven-requisitions.delete') ||
                                                    auth()->user()->can('restore', $pivot));
                                            @endphp

                                            @if($canRestore)
                                                <form method="POST"
                                                      action="{{ route('requisitions.knit-woven.pivot.finalized.restore', $pivot) }}"
                                                      style="display:inline"
                                                      onsubmit="return confirm('Restore this finalized pivot snapshot?');">
                                                    @csrf
                                                    <button class="btn btn-xxs btn-outline-success ms-1">Restore</button>
                                                </form>
                                            @endif

                                            @if(auth()->check() && (auth()->user()->hasRole(['Super Admin','Admin']) ||
                                                auth()->user()->hasPermission('knit-woven-requisitions.delete')))
                                                <form method="POST"
                                                      action="{{ route('requisitions.knit-woven.pivot.finalized.delete', $pivot) }}"
                                                      style="display:inline"
                                                      onsubmit="return confirm('Permanently delete this finalized pivot snapshot?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-xxs btn-danger ms-1">Delete Permanently</button>
                                                </form>
                                            @endif

                                        @else
                                            @if($canDeleteFallback)
                                                <form method="POST"
                                                      action="{{ route('requisitions.knit-woven.pivot.finalized.delete', $pivot) }}"
                                                      style="display:inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this finalized pivot snapshot?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-xxs btn-danger ms-1">Delete</button>
                                                </form>
                                            @endif
                                        @endif

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="mt-2">
                    {{ $pivots->links() }}
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
