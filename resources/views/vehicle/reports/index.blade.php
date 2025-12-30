@extends('layouts.vertical', ['title' => 'Vehicle Reports Dashboard'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Reports Dashboard'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Reports Overview</h4>
                </div>
                <div class="card-body">
                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h3 class="card-title text-white">{{ number_format($stats['total_trips']) }}</h3>
                                            <p class="card-text">Total Trips</p>
                                        </div>
                                        <i class="ti ti-route fs-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h3 class="card-title text-white">{{ $stats['active_vehicles'] }}/{{ $stats['total_vehicles'] }}</h3>
                                            <p class="card-text">Active Vehicles</p>
                                        </div>
                                        <i class="ti ti-car fs-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h3 class="card-title text-white">৳{{ number_format($stats['monthly_revenue'], 0) }}</h3>
                                            <p class="card-text">Monthly Revenue</p>
                                        </div>
                                        <i class="ti ti-currency-taka fs-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h3 class="card-title text-white">৳{{ number_format($stats['monthly_fuel_cost'], 0) }}</h3>
                                            <p class="card-text">Monthly Fuel Cost</p>
                                        </div>
                                        <i class="ti ti-gas-station fs-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Report Links -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="ti ti-route fs-1 text-primary mb-3"></i>
                                    <h5 class="card-title">Trip Report</h5>
                                    <p class="card-text">Detailed trip analysis with KM, time, and revenue breakdown</p>
                                    <a href="{{ route('vehicle.reports.trips') }}" class="btn btn-primary">View Report</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="ti ti-receipt fs-1 text-success mb-3"></i>
                                    <h5 class="card-title">Billing Report</h5>
                                    <p class="card-text">Customer-wise billing analysis and revenue tracking</p>
                                    <a href="{{ route('vehicle.reports.billing') }}" class="btn btn-success">View Report</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="ti ti-gas-station fs-1 text-info mb-3"></i>
                                    <h5 class="card-title">Fuel Report</h5>
                                    <p class="card-text">Vehicle-wise fuel consumption and cost analysis</p>
                                    <a href="{{ route('vehicle.reports.fuel') }}" class="btn btn-info">View Report</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="ti ti-tools fs-1 text-warning mb-3"></i>
                                    <h5 class="card-title">Maintenance Report</h5>
                                    <p class="card-text">Vehicle maintenance history and cost tracking</p>
                                    <a href="{{ route('vehicle.reports.maintenance') }}" class="btn btn-warning">View Report</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="ti ti-coin fs-1 text-danger mb-3"></i>
                                    <h5 class="card-title">Cost Report</h5>
                                    <p class="card-text">Comprehensive cost analysis and profitability report</p>
                                    <a href="{{ route('vehicle.reports.cost') }}" class="btn btn-danger">View Report</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection