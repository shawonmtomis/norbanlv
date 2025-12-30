@extends('layouts.vertical', ['title' => 'Vehicle Management'])

@section('css')
@endsection

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'All Vehicles'])
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">All Vehicles</h5>
                    <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus"></i> Add Vehicle
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Vehicle Number</th>
                                <th>Make & Model</th>
                                <th>Type</th>
                                <th>Driver</th>
                                <th>Status</th>
                                <th>Last Maintenance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicles as $vehicle)
                            <tr>
                                <td>
                                    <strong>{{ $vehicle->vehicle_number }}</strong>
                                </td>
                                <td>
                                    {{ $vehicle->make }} {{ $vehicle->model }}
                                    <small class="text-muted d-block">{{ $vehicle->year }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($vehicle->type) }}</span>
                                </td>
                                <td>
                                    @if($vehicle->currentDriver)
                                        <div>
                                            <strong>{{ $vehicle->currentDriver->name }}</strong>
                                            <small class="text-muted d-block">{{ $vehicle->currentDriver->phone }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">No Driver Assigned</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'active' => 'success',
                                            'maintenance' => 'warning',
                                            'inactive' => 'secondary',
                                            'out_of_service' => 'danger'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$vehicle->status] ?? 'secondary' }}">
                                        {{ ucwords(str_replace('_', ' ', $vehicle->status)) }}
                                    </span>
                                </td>
                                <td>
                                    @if($vehicle->last_maintenance_date)
                                        {{ $vehicle->last_maintenance_date->format('M d, Y') }}
                                        <small class="text-muted d-block">{{ $vehicle->last_maintenance_km ?? 'N/A' }} KM</small>
                                    @else
                                        <span class="text-muted">No Maintenance</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" 
                                                    onclick="return confirm('Are you sure you want to delete this vehicle?')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No vehicles found. <a href="{{ route('vehicles.create') }}">Add the first vehicle</a>.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($vehicles->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $vehicles->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $totalVehicles }}</h4>
                        <p class="card-text">Total Vehicles</p>
                    </div>
                    <div class="align-self-center">
                        <i class="ti ti-car fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $activeVehicles }}</h4>
                        <p class="card-text">Active Vehicles</p>
                    </div>
                    <div class="align-self-center">
                        <i class="ti ti-check fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $maintenanceVehicles }}</h4>
                        <p class="card-text">Under Maintenance</p>
                    </div>
                    <div class="align-self-center">
                        <i class="ti ti-tools fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $unassignedVehicles }}</h4>
                        <p class="card-text">Unassigned</p>
                    </div>
                    <div class="align-self-center">
                        <i class="ti ti-user-off fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection