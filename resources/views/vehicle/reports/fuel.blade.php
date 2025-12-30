@extends('layouts.vertical', ['title' => 'Fuel Report'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Fuel Report'])

    <div class="row">
        <div class="col-12">
            <!-- Filter Card -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Filter Options</h4>
                </div>
                <div class="card-body">
                    <form id="filterForm" method="GET" action="{{ route('vehicle.reports.fuel') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ request('date_to', now()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <label for="vehicle_id" class="form-label">Vehicle</label>
                                <select class="form-select" id="vehicle_id" name="vehicle_id">
                                    <option value="">All Vehicles</option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}" 
                                                {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->registration_no }} - {{ $vehicle->model }}</option>
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="fuel_type" class="form-label">Fuel Type</label>
                                <select class="form-select" id="fuel_type" name="fuel_type">
                                    <option value="">All Types</option>
                                    <option value="petrol" {{ request('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                    <option value="diesel" {{ request('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                    <option value="cng" {{ request('fuel_type') == 'cng' ? 'selected' : '' }}>CNG</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'fuel', 'format' => 'excel'] + request()->all()) }}" 
                                   class="btn btn-success">Export Excel</a>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'fuel', 'format' => 'pdf'] + request()->all()) }}" 
                                   class="btn btn-danger">Export PDF</a>
                                <a href="{{ route('vehicle.reports.fuel') }}" class="btn btn-secondary">Clear</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ number_format($summary['total_fuel_liters'] ?? 0, 1) }}L</h4>
                                    <p class="mb-0">Total Fuel</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-gas-station fs-1"></i>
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
                                    <h4>৳{{ number_format($summary['total_fuel_cost']) }}</h4>
                                    <p class="mb-0">Total Cost</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-currency-taka fs-1"></i>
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
                                    <h4>{{ number_format($summary['avg_fuel_efficiency'], 1) }} KM/L</h4>
                                    <p class="mb-0">Avg. Efficiency</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-speedometer fs-1"></i>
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
                                    <h4>৳{{ number_format($summary['avg_cost_per_km'], 2) }}</h4>
                                    <p class="mb-0">Avg. Cost/KM</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-calculator fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicle-wise Fuel Summary -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Vehicle-wise Fuel Consumption</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="vehicleFuelTable">
                            <thead>
                                <tr>
                                    <th>Vehicle</th>
                                    <th>Total Fuel (L)</th>
                                    <th>Total Cost</th>
                                    <th>Total KM</th>
                                    <th>Efficiency (KM/L)</th>
                                    <th>Cost per KM</th>
                                    <th>Fuel Entries</th>
                                    <th>Last Refuel</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehicle_fuel_summary as $vehicle_fuel)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $vehicle_fuel->vehicle->registration_no ?? $vehicle_fuel->registration_no ?? 'N/A' }}</strong><br>
                                                <small class="text-muted">{{ $vehicle_fuel->model }}</small>
                                            </div>
                                        </td>
                                        <td>{{ number_format($vehicle_fuel->total_fuel_liters, 1) }}L</td>
                                        <td>৳{{ number_format($vehicle_fuel->total_fuel_cost, 2) }}</td>
                                        <td>{{ number_format($vehicle_fuel->total_km, 0) }} KM</td>
                                        <td>{{ number_format($vehicle_fuel->fuel_efficiency, 1) }} KM/L</td>
                                        <td>৳{{ number_format($vehicle_fuel->cost_per_km, 2) }}</td>
                                        <td>{{ $vehicle_fuel->fuel_entries_count }}</td>
                                        <td>{{ $vehicle_fuel->last_refuel_date ? date('Y-m-d', strtotime($vehicle_fuel->last_refuel_date)) : 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No fuel data found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Detailed Fuel Logs -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="card-title">Fuel Log Details</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="fuelLogsTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Driver</th>
                                    <th>Fuel Type</th>
                                    <th>Quantity (L)</th>
                                    <th>Rate per L</th>
                                    <th>Total Cost</th>
                                    <th>Odometer</th>
                                    <th>Station</th>
                                    <th>Voucher</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fuel_logs as $log)
                                    <tr>
                                        <td>{{ $log->fuel_date->format('Y-m-d') }}</td>
                                        <td>{{ $log->vehicle->registration_no ?? 'N/A' }}</td>
                                        <td>{{ $log->driver->name ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($log->fuel_type) }}</td>
                                        <td>{{ number_format($log->quantity_liters, 2) }}L</td>
                                        <td>৳{{ number_format($log->rate_per_liter, 2) }}</td>
                                        <td>৳{{ number_format($log->total_cost, 2) }}</td>
                                        <td>{{ number_format($log->odometer_reading) }} KM</td>
                                        <td>{{ $log->fuel_station ?? 'N/A' }}</td>
                                        <td>{{ $log->voucher_number ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No fuel logs found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($fuel_logs->hasPages())
                        <div class="mt-3">
                            {{ $fuel_logs->appends(request()->all())->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Fuel Efficiency Chart -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="card-title">Fuel Efficiency Trend</h4>
                </div>
                <div class="card-body">
                    <canvas id="fuelEfficiencyChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    $('#vehicleFuelTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "dom": 'Bfrtip',
        "buttons": [
            'copy', 'excel', 'pdf', 'print'
        ]
    });

    $('#fuelLogsTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "dom": 'Bfrtip',
        "buttons": [
            'copy', 'excel', 'pdf', 'print'
        ]
    });

    // Fuel Efficiency Chart
    const ctx = document.getElementById('fuelEfficiencyChart').getContext('2d');
    const chartData = @json($chart_data);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Fuel Efficiency (KM/L)',
                data: chartData.efficiency,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.1)',
                tension: 0.1
            }, {
                label: 'Cost per KM (৳)',
                data: chartData.cost_per_km,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.1)',
                yAxisID: 'y1',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Date'
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Fuel Efficiency (KM/L)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Cost per KM (৳)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
});
</script>
@endpush