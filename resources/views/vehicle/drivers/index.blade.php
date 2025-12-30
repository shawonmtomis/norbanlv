@extends('layouts.vertical', ['title' => 'Drivers'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Drivers'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Driver Management</h4>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('vehicle.drivers.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus"></i> Add Driver
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="driversTable">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Driver Info</th>
                                    <th>License</th>
                                    <th>Contact</th>
                                    <th>Experience</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($drivers as $driver)
                                    <tr>
                                        <td>
                                            @if($driver->photo)
                                                <img src="{{ asset('storage/' . $driver->photo) }}" 
                                                     alt="{{ $driver->name }}" 
                                                     class="rounded-circle" 
                                                     width="40" height="40">
                                            @else
                                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="ti ti-user text-white"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <h6 class="mb-0">{{ $driver->name }}</h6>
                                                <small class="text-muted">{{ $driver->driver_id }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="fw-medium">{{ $driver->license_no }}</span><br>
                                                <small class="text-muted">
                                                    Exp: {{ $driver->license_expiry ? $driver->license_expiry->format('M d, Y') : 'N/A' }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <i class="ti ti-phone"></i> {{ $driver->phone }}<br>
                                                @if($driver->email)
                                                    <small class="text-muted"><i class="ti ti-mail"></i> {{ $driver->email }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($driver->years_of_experience)
                                                {{ $driver->years_of_experience }} years
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($driver->status == 'active')
                                                <span class="badge bg-success">Active</span>
                                            @elseif($driver->status == 'inactive')
                                                <span class="badge bg-secondary">Inactive</span>
                                            @elseif($driver->status == 'suspended')
                                                <span class="badge bg-danger">Suspended</span>
                                            @else
                                                <span class="badge bg-warning">{{ ucfirst($driver->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('vehicle.drivers.show', $driver) }}" 
                                                   class="btn btn-outline-info btn-sm" title="View">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('vehicle.drivers.edit', $driver) }}" 
                                                   class="btn btn-outline-primary btn-sm" title="Edit">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-warning btn-sm" 
                                                        onclick="toggleStatus('{{ $driver->id }}')" 
                                                        title="Toggle Status">
                                                    <i class="ti ti-{{ $driver->status == 'active' ? 'pause' : 'play' }}"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-danger btn-sm" 
                                                        onclick="deleteDriver('{{ $driver->id }}')" 
                                                        title="Delete">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="ti ti-users" style="font-size: 48px; opacity: 0.5;"></i>
                                            <div class="mt-2">No drivers found. <a href="{{ route('vehicle.drivers.create') }}">Add your first driver</a></div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($drivers->hasPages())
                        <div class="mt-3">
                            {{ $drivers->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-primary">{{ $stats['total'] ?? 0 }}</h3>
                            <p class="mb-0 text-muted">Total Drivers</p>
                        </div>
                        <div class="text-primary">
                            <i class="ti ti-users fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-success">{{ $stats['active'] ?? 0 }}</h3>
                            <p class="mb-0 text-muted">Active Drivers</p>
                        </div>
                        <div class="text-success">
                            <i class="ti ti-check fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-warning">{{ $stats['on_trip'] ?? 0 }}</h3>
                            <p class="mb-0 text-muted">On Trip</p>
                        </div>
                        <div class="text-warning">
                            <i class="ti ti-car fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-danger">{{ $stats['license_expiring'] ?? 0 }}</h3>
                            <p class="mb-0 text-muted">License Expiring</p>
                        </div>
                        <div class="text-danger">
                            <i class="ti ti-alert-triangle fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#driversTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "order": [[1, "asc"]], // Sort by driver name
        "columnDefs": [
            { "orderable": false, "targets": [0, 6] } // Disable sorting for photo and actions columns
        ]
    });
});

function toggleStatus(driverId) {
    if (confirm('Are you sure you want to change the status of this driver?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/drivers/${driverId}/toggle-status`;
        form.style.display = 'none';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteDriver(driverId) {
    if (confirm('Are you sure you want to delete this driver? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/drivers/${driverId}`;
        form.style.display = 'none';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush