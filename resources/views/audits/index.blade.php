@extends('layouts.vertical', ['title' => 'Audit Sessions'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Audit Sessions'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-clipboard-check me-2"></i>Audit Sessions
                        </h4>
                        <a href="{{ route('audits.create') }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus me-1"></i> Create Audit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('ok'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ti ti-check-circle me-2"></i>{{ session('ok') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6">
                            <div class="card border-start border-primary border-4 bg-light-primary">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded-circle bg-primary">
                                                <span class="avatar-title bg-primary rounded-circle">
                                                    <i class="ti ti-clipboard-check text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Total Audits</h6>
                                            <p class="text-muted mb-0">{{ $sessions->total() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card border-start border-warning border-4 bg-light-warning">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded-circle bg-warning">
                                                <span class="avatar-title bg-warning rounded-circle">
                                                    <i class="ti ti-clock text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Pending</h6>
                                            <p class="text-muted mb-0">{{ $sessions->where('status', 'pending')->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card border-start border-info border-4 bg-light-info">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded-circle bg-info">
                                                <span class="avatar-title bg-info rounded-circle">
                                                    <i class="ti ti-progress text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">In Progress</h6>
                                            <p class="text-muted mb-0">{{ $sessions->where('status', 'in_progress')->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card border-start border-success border-4 bg-light-success">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded-circle bg-success">
                                                <span class="avatar-title bg-success rounded-circle">
                                                    <i class="ti ti-check text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Completed</h6>
                                            <p class="text-muted mb-0">{{ $sessions->where('status', 'completed')->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Table -->
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="ti ti-clipboard me-1"></i>Audit Name</th>
                                    <th><i class="ti ti-calendar me-1"></i>Scheduled Date</th>
                                    <th><i class="ti ti-flag me-1"></i>Status</th>
                                    <th><i class="ti ti-user me-1"></i>Created By</th>
                                    <th><i class="ti ti-list me-1"></i>Scope</th>
                                    <th><i class="ti ti-settings me-1"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sessions as $session)
                                    <tr>
                                        <td>
                                            <div class="fw-medium">{{ $session->name }}</div>
                                            @if($session->description)
                                                <small class="text-muted">{{ Str::limit($session->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($session->scheduled_for)
                                                <div class="fw-medium">{{ $session->scheduled_for->format('M d, Y') }}</div>
                                                <small class="text-muted">{{ $session->scheduled_for->diffForHumans() }}</small>
                                            @else
                                                <span class="text-muted">Not scheduled</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'in_progress' => 'info',
                                                    'completed' => 'success',
                                                    'cancelled' => 'danger'
                                                ];
                                                $statusColor = $statusColors[$session->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $statusColor }}">
                                                {{ str_replace('_', ' ', ucwords($session->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="ti ti-user me-1 text-muted"></i>
                                            {{ optional($session->creator)->name ?? 'System' }}
                                        </td>
                                        <td>
                                            @if($session->scope && is_array($session->scope) && isset($session->scope['type']))
                                                @php
                                                    $scopeType = $session->scope['type'];
                                                    $scopeValue = $session->scope['value'] ?? null;
                                                    $scopeDisplay = ucfirst(str_replace('_', ' ', $scopeType));
                                                    
                                                    // Try to get the actual name based on scope type and value
                                                    if ($scopeValue) {
                                                        try {
                                                            switch($scopeType) {
                                                                case 'department':
                                                                    $dept = \App\Models\System\Department::find($scopeValue);
                                                                    $scopeDisplay = $dept ? $dept->name : $scopeDisplay;
                                                                    break;
                                                                case 'factory':
                                                                    $factory = \App\Models\System\Factory::find($scopeValue);
                                                                    $scopeDisplay = $factory ? $factory->name : $scopeDisplay;
                                                                    break;
                                                                case 'location':
                                                                    $location = \App\Models\System\Location::find($scopeValue);
                                                                    $scopeDisplay = $location ? $location->name : $scopeDisplay;
                                                                    break;
                                                                case 'asset_type':
                                                                    $assetType = \App\Models\AssetType::find($scopeValue);
                                                                    $scopeDisplay = $assetType ? $assetType->name : $scopeDisplay;
                                                                    break;
                                                            }
                                                        } catch(\Exception $e) {
                                                            // Keep default display if error occurs
                                                        }
                                                    }
                                                @endphp
                                                <span class="badge bg-info">{{ $scopeDisplay }}</span>
                                                <br><small class="text-muted">{{ ucfirst(str_replace('_', ' ', $scopeType)) }}</small>
                                            @else
                                                <span class="text-muted"><i class="ti ti-world me-1"></i>All Assets</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('audits.show', $session) }}" 
                                                   class="btn btn-sm btn-outline-info" 
                                                   data-bs-toggle="tooltip" 
                                                   title="View Details">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('audits.edit', $session) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   data-bs-toggle="tooltip" 
                                                   title="Edit Audit">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <form action="{{ route('audits.destroy', $session) }}" method="POST" 
                                                      style="display: inline-block;" 
                                                      onsubmit="return confirm('Are you sure you want to delete this audit session? This action cannot be undone.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger" 
                                                            data-bs-toggle="tooltip" 
                                                            title="Delete Audit">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Enhanced Pagination -->
                    @if($sessions->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $sessions->firstItem() }} to {{ $sessions->lastItem() }} of {{ $sessions->total() }} results
                            </div>
                            {{ $sessions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush