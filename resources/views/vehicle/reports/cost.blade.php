@extends('layouts.vertical', ['title' => 'Cost Report'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Cost Report'])

    <div class="row">
        <div class="col-12">
            <!-- Filter Card -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Filter Options</h4>
                </div>
                <div class="card-body">
                    <form id="filterForm" method="GET" action="{{ route('vehicle.reports.cost') }}">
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
                                <label for="cost_category" class="form-label">Cost Category</label>
                                <select class="form-select" id="cost_category" name="cost_category">
                                    <option value="">All Categories</option>
                                    <option value="fuel" {{ request('cost_category') == 'fuel' ? 'selected' : '' }}>Fuel</option>
                                    <option value="maintenance" {{ request('cost_category') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="insurance" {{ request('cost_category') == 'insurance' ? 'selected' : '' }}>Insurance</option>
                                    <option value="driver_salary" {{ request('cost_category') == 'driver_salary' ? 'selected' : '' }}>Driver Salary</option>
                                    <option value="other" {{ request('cost_category') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'cost', 'format' => 'excel'] + request()->all()) }}" 
                                   class="btn btn-success">Export Excel</a>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'cost', 'format' => 'pdf'] + request()->all()) }}" 
                                   class="btn btn-danger">Export PDF</a>
                                <a href="{{ route('vehicle.reports.cost') }}" class="btn btn-secondary">Clear</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>৳{{ number_format($summary['total_revenue']) }}</h4>
                                    <p class="mb-0">Total Revenue</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-trending-up fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>৳{{ number_format($summary['total_costs'] ?? 0) }}</h4>
                                    <p class="mb-0">Total Costs</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-trending-down fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-{{ $summary['net_profit'] >= 0 ? 'success' : 'warning' }} text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>৳{{ number_format($summary['net_profit']) }}</h4>
                                    <p class="mb-0">Net Profit</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-{{ $summary['net_profit'] >= 0 ? 'chart-line' : 'chart-line-down' }} fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ number_format($summary['profit_margin'], 1) }}%</h4>
                                    <p class="mb-0">Profit Margin</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-percentage fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cost Breakdown -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Cost Breakdown</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="costBreakdownChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Revenue vs Cost Trend</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="revenueVsCostChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicle-wise Cost Analysis -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Vehicle-wise Cost Analysis</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="vehicleCostTable">
                            <thead>
                                <tr>
                                    <th>Vehicle</th>
                                    <th>Revenue</th>
                                    <th>Fuel Cost</th>
                                    <th>Maintenance</th>
                                    <th>Driver Salary</th>
                                    <th>Other Costs</th>
                                    <th>Total Costs</th>
                                    <th>Profit</th>
                                    <th>Margin %</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehicle_cost_analysis as $vehicle_cost)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $vehicle_cost['vehicle']->registration_no ?? 'N/A' }}</strong><br>
                                                <small class="text-muted">{{ $vehicle_cost->model }}</small>
                                            </div>
                                        </td>
                                        <td>৳{{ number_format($vehicle_cost->total_revenue, 2) }}</td>
                                        <td>৳{{ number_format($vehicle_cost->fuel_cost, 2) }}</td>
                                        <td>৳{{ number_format($vehicle_cost->maintenance_cost, 2) }}</td>
                                        <td>৳{{ number_format($vehicle_cost->driver_salary, 2) }}</td>
                                        <td>৳{{ number_format($vehicle_cost->other_costs, 2) }}</td>
                                        <td>৳{{ number_format($vehicle_cost->total_costs, 2) }}</td>
                                        <td class="{{ $vehicle_cost->profit >= 0 ? 'text-success' : 'text-danger' }}">
                                            ৳{{ number_format($vehicle_cost->profit, 2) }}
                                        </td>
                                        <td class="{{ $vehicle_cost->profit_margin >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ number_format($vehicle_cost->profit_margin, 1) }}%
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No cost data found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Monthly Cost Summary -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="card-title">Monthly Cost Summary</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="monthlyCostTable">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Revenue</th>
                                    <th>Fuel</th>
                                    <th>Maintenance</th>
                                    <th>Salaries</th>
                                    <th>Insurance</th>
                                    <th>Other</th>
                                    <th>Total Costs</th>
                                    <th>Profit</th>
                                    <th>Margin %</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($monthly_cost_summary as $monthly)
                                    <tr>
                                        <td>{{ $monthly->month_year }}</td>
                                        <td>৳{{ number_format($monthly->total_revenue, 2) }}</td>
                                        <td>৳{{ number_format($monthly->fuel_cost, 2) }}</td>
                                        <td>৳{{ number_format($monthly->maintenance_cost, 2) }}</td>
                                        <td>৳{{ number_format($monthly->salary_cost, 2) }}</td>
                                        <td>৳{{ number_format($monthly->insurance_cost, 2) }}</td>
                                        <td>৳{{ number_format($monthly->other_cost, 2) }}</td>
                                        <td>৳{{ number_format($monthly->total_costs, 2) }}</td>
                                        <td class="{{ $monthly->profit >= 0 ? 'text-success' : 'text-danger' }}">
                                            ৳{{ number_format($monthly->profit, 2) }}
                                        </td>
                                        <td class="{{ $monthly->profit_margin >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ number_format($monthly->profit_margin, 1) }}%
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No monthly data found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Detailed Cost Transactions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="card-title">Detailed Cost Transactions</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="costTransactionsTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Vendor</th>
                                    <th>Reference</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cost_transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->transaction_date->format('Y-m-d') }}</td>
                                        <td>{{ $transaction->vehicle->registration_no ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($transaction->category == 'fuel') bg-primary 
                                                @elseif($transaction->category == 'maintenance') bg-warning 
                                                @elseif($transaction->category == 'insurance') bg-info 
                                                @elseif($transaction->category == 'driver_salary') bg-success 
                                                @else bg-secondary 
                                                @endif">
                                                {{ ucfirst(str_replace('_', ' ', $transaction->category)) }}
                                            </span>
                                        </td>
                                        <td>{{ $transaction->description }}</td>
                                        <td>৳{{ number_format($transaction->amount, 2) }}</td>
                                        <td>{{ $transaction->vendor ?? 'N/A' }}</td>
                                        <td>{{ $transaction->reference_number ?? 'N/A' }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    onclick="viewTransactionDetails({{ $transaction->id }})">
                                                View
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No cost transactions found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($cost_transactions->hasPages())
                        <div class="mt-3">
                            {{ $cost_transactions->appends(request()->all())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    $('#vehicleCostTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "dom": 'Bfrtip',
        "buttons": [
            'copy', 'excel', 'pdf', 'print'
        ]
    });

    $('#monthlyCostTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "dom": 'Bfrtip',
        "buttons": [
            'copy', 'excel', 'pdf', 'print'
        ]
    });

    $('#costTransactionsTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "dom": 'Bfrtip',
        "buttons": [
            'copy', 'excel', 'pdf', 'print'
        ]
    });

    // Cost Breakdown Chart (Pie Chart)
    const costCtx = document.getElementById('costBreakdownChart').getContext('2d');
    const costBreakdown = @json($cost_breakdown);
    
    new Chart(costCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(costBreakdown),
            datasets: [{
                data: Object.values(costBreakdown),
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF',
                    '#FF9F40'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                title: {
                    display: true,
                    text: 'Cost Distribution'
                }
            }
        }
    });

    // Revenue vs Cost Chart (Line Chart)
    const trendCtx = document.getElementById('revenueVsCostChart').getContext('2d');
    const trendData = @json($trend_data);
    
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendData.labels,
            datasets: [{
                label: 'Revenue (৳)',
                data: trendData.revenue,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                tension: 0.1
            }, {
                label: 'Total Costs (৳)',
                data: trendData.costs,
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Month'
                    }
                },
                y: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Amount (৳)'
                    }
                }
            }
        }
    });
});

function viewTransactionDetails(transactionId) {
    // Open modal or redirect to transaction details
    window.location.href = `{{ route('vehicle.transactions.show', ['transaction' => '__TRANSACTION__']) }}`.replace('__TRANSACTION__', transactionId);
}
</script>
@endpush