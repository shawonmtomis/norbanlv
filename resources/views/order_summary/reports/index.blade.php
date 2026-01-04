@extends('layouts.vertical', ['title' => 'Order Summary Reports'])

@section('content')

@include('layouts.partials.page-title', [
    'subtitle' => 'Order Summary',
    'title' => 'Reports Dashboard'
])

<div class="row">
    <!-- LDD wise Reports -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-calendar-clock text-primary"></i>
                    📅 LDD wise Pending Summary
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Track pending items based on Last Delivery Date (LDD)</p>
                
                <div class="list-group list-group-flush">
                    <a href="{{ route('order-summary.reports.ldd-summary', ['type' => 'fabric_booking_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">🧵 Fabric Booking Pending</h6>
                                <small class="text-muted">Track fabric booking status and delays</small>
                            </div>
                            <span class="badge bg-warning">Pending</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('order-summary.reports.ldd-summary', ['type' => 'trims_booking_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">✂️ Trims Booking Pending</h6>
                                <small class="text-muted">Monitor trims procurement status</small>
                            </div>
                            <span class="badge bg-info">Tracking</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('order-summary.reports.ldd-summary', ['type' => 'base_hanger_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">🏷️ Base Hanger/Fabric Pending</h6>
                                <small class="text-muted">Base hanger submission & approval status</small>
                            </div>
                            <span class="badge bg-primary">Samples</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('order-summary.reports.ldd-summary', ['type' => 'black_seal_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">⚫ Black Seal/Fit Sample Pending</h6>
                                <small class="text-muted">Black seal and fit sample tracking</small>
                            </div>
                            <span class="badge bg-secondary">Quality</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('order-summary.reports.ldd-summary', ['type' => 'ffp_gss_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">✅ FFP/GSS Sample Pending</h6>
                                <small class="text-muted">Final approval and GSS sample status</small>
                            </div>
                            <span class="badge bg-success">Final</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- RFI wise Reports -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-truck-fast text-success"></i>
                    🚚 RFI wise Pending Summary
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Track pending items based on Ready For Inspection (RFI) date</p>
                
                <div class="list-group list-group-flush">
                    <a href="{{ route('order-summary.reports.rfi-summary', ['type' => 'fabric_booking_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">🧵 Fabric Booking Pending</h6>
                                <small class="text-muted">RFI-based fabric booking tracking</small>
                            </div>
                            <span class="badge bg-warning">Pending</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('order-summary.reports.rfi-summary', ['type' => 'trims_booking_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">✂️ Trims Booking Pending</h6>
                                <small class="text-muted">RFI-based trims procurement status</small>
                            </div>
                            <span class="badge bg-info">Tracking</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('order-summary.reports.rfi-summary', ['type' => 'base_hanger_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">🏷️ Base Hanger/Fabric Pending</h6>
                                <small class="text-muted">RFI-based base hanger tracking</small>
                            </div>
                            <span class="badge bg-primary">Samples</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('order-summary.reports.rfi-summary', ['type' => 'black_seal_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">⚫ Black Seal/Fit Sample Pending</h6>
                                <small class="text-muted">RFI-based black seal tracking</small>
                            </div>
                            <span class="badge bg-secondary">Quality</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('order-summary.reports.rfi-summary', ['type' => 'ffp_gss_pending']) }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">✅ FFP/GSS Sample Pending</h6>
                                <small class="text-muted">RFI-based final approval tracking</small>
                            </div>
                            <span class="badge bg-success">Final</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pivot Reports Row -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-table-large text-purple"></i>
                    📊 Buyer Month Wise LDD Analysis
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="{{ route('order-summary.reports.buyer-month-ldd') }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">📈 LDD Pivot Table</h6>
                                <small class="text-muted">Buyer and department wise monthly LDD breakdown</small>
                            </div>
                            <span class="badge bg-purple">Pivot</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-table-large text-orange"></i>
                    📊 Buyer Month Wise RFI Analysis
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="{{ route('order-summary.reports.buyer-month-rfi') }}" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">📈 RFI Pivot Table</h6>
                                <small class="text-muted">Buyer and department wise monthly RFI breakdown</small>
                            </div>
                            <span class="badge bg-orange">Pivot</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Row -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">📊 Quick Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="border-end">
                            <h3 class="text-danger" id="overdueCount">-</h3>
                            <p class="text-muted mb-0">🔴 Overdue Items</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border-end">
                            <h3 class="text-warning" id="urgentCount">-</h3>
                            <p class="text-muted mb-0">🟡 Urgent (≤3 days)</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border-end">
                            <h3 class="text-info" id="warningCount">-</h3>
                            <p class="text-muted mb-0">🟠 Warning (≤7 days)</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <h3 class="text-success" id="normalCount">-</h3>
                        <p class="text-muted mb-0">🟢 Normal (>7 days)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Helper -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card bg-light">
            <div class="card-body">
                <h6 class="card-title">🔍 How to Use Reports</h6>
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li><i class="mdi mdi-check text-success"></i> <strong>LDD Reports:</strong> Track items based on delivery deadlines</li>
                            <li><i class="mdi mdi-check text-success"></i> <strong>RFI Reports:</strong> Monitor production readiness dates</li>
                            <li><i class="mdi mdi-check text-success"></i> <strong>Filters:</strong> Use date range and buyer filters for specific analysis</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li><i class="mdi mdi-export text-primary"></i> <strong>Export:</strong> Download reports as Excel/PDF</li>
                            <li><i class="mdi mdi-refresh text-info"></i> <strong>Real-time:</strong> Data updates automatically</li>
                            <li><i class="mdi mdi-alert text-warning"></i> <strong>Alerts:</strong> Color-coded urgency levels</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.bg-purple {
    background-color: #6f42c1 !important;
}

.bg-orange {
    background-color: #fd7e14 !important;
}

.text-purple {
    color: #6f42c1 !important;
}

.text-orange {
    color: #fd7e14 !important;
}

.btn-purple {
    background-color: #6f42c1;
    border-color: #6f42c1;
    color: white;
}

.btn-purple:hover {
    background-color: #5a359a;
    border-color: #5a359a;
    color: white;
}

.btn-orange {
    background-color: #fd7e14;
    border-color: #fd7e14;
    color: white;
}

.btn-orange:hover {
    background-color: #e66a00;
    border-color: #e66a00;
    color: white;
}
</style>
@endpush

@push('js')
<script>
$(document).ready(function() {
    // Load quick statistics
    loadQuickStats();
});

function loadQuickStats() {
    // This will be implemented to load real-time statistics
    // For now, placeholder values
    $('#overdueCount').text('12');
    $('#urgentCount').text('8');
    $('#warningCount').text('25');
    $('#normalCount').text('156');
}
</script>
@endpush