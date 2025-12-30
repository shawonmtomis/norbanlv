@extends('layouts.vertical', ['title' => 'Configuration Management'])

@section('title', 'System Configuration')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item active">Configuration</li>
                    </ol>
                </div>
                <h4 class="page-title">System Configuration</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Weekend Configuration -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Weekend Configuration</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#weekendModal">
                        <i class="mdi mdi-plus"></i> Add Weekend
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Multiplier</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($weekends ?? [] as $weekend)
                                <tr>
                                    <td><strong>{{ $weekend->name }}</strong></td>
                                    <td>{{ $weekend->multiplier }}x</td>
                                    <td>
                                        @if($weekend->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-warning" 
                                                    onclick="toggleStatus({{ $weekend->id }})" title="Toggle Status">
                                                <i class="mdi mdi-{{ $weekend->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteConfig({{ $weekend->id }})" title="Delete">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No weekend configurations found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Holiday Configuration -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Holiday Configuration</h5>
                    <div>
                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="mdi mdi-upload"></i> Import CSV
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#holidayModal">
                            <i class="mdi mdi-plus"></i> Add Holiday
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Holiday</th>
                                    <th>Date</th>
                                    <th>Multiplier</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($holidays ?? [] as $holiday)
                                <tr>
                                    <td><strong>{{ $holiday->name }}</strong></td>
                                    <td>{{ $holiday->date->format('M d, Y') }}</td>
                                    <td>{{ $holiday->multiplier }}x</td>
                                    <td>
                                        @if($holiday->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-warning" 
                                                    onclick="toggleStatus({{ $holiday->id }})" title="Toggle Status">
                                                <i class="mdi mdi-{{ $holiday->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteConfig({{ $holiday->id }})" title="Delete">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No holiday configurations found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rate Calculator -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Rate Calculator</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="calc_date">Date:</label>
                                <input type="date" class="form-control" id="calc_date" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-info form-control" onclick="checkRate()">
                                    <i class="mdi mdi-calculator"></i> Check Rate Multiplier
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div id="rate_result" class="mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Weekend Modal -->
<div class="modal fade" id="weekendModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('vehicle.configuration.weekend.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Weekend Configuration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="weekend_name">Weekend Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="weekend_name" name="name" 
                               placeholder="e.g., Friday" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="day_of_week">Day of Week <span class="text-danger">*</span></label>
                        <select class="form-control" id="day_of_week" name="day_of_week" required>
                            <option value="">Select Day</option>
                            <option value="0">Sunday</option>
                            <option value="1">Monday</option>
                            <option value="2">Tuesday</option>
                            <option value="3">Wednesday</option>
                            <option value="4">Thursday</option>
                            <option value="5">Friday</option>
                            <option value="6">Saturday</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="weekend_multiplier">Rate Multiplier <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="weekend_multiplier" name="multiplier" 
                               step="0.1" min="1" max="5" value="1.5" required>
                        <small class="form-text text-muted">e.g., 1.5 means 1.5x normal rate</small>
                    </div>
                    <div class="form-group mb-3">
                        <label for="weekend_extra_rate">Extra Fixed Rate (Optional)</label>
                        <input type="number" class="form-control" id="weekend_extra_rate" name="extra_rate" 
                               step="0.01" min="0" value="0">
                    </div>
                    <div class="form-group">
                        <label for="weekend_notes">Notes</label>
                        <textarea class="form-control" id="weekend_notes" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Weekend</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Holiday Modal -->
<div class="modal fade" id="holidayModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('vehicle.configuration.holiday.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Holiday Configuration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="holiday_name">Holiday Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="holiday_name" name="name" 
                               placeholder="e.g., Eid-ul-Fitr" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="holiday_date">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="holiday_date" name="date" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="holiday_multiplier">Rate Multiplier <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="holiday_multiplier" name="multiplier" 
                               step="0.1" min="1" max="5" value="2.0" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="holiday_extra_rate">Extra Fixed Rate (Optional)</label>
                        <input type="number" class="form-control" id="holiday_extra_rate" name="extra_rate" 
                               step="0.01" min="0" value="0">
                    </div>
                    <div class="form-group">
                        <label for="holiday_notes">Notes</label>
                        <textarea class="form-control" id="holiday_notes" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Holiday</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Import CSV Modal -->
<div class="modal fade" id="importModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('vehicle.configuration.import-holidays') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Holidays from CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="csv_file">CSV File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="csv_file" name="file" 
                               accept=".csv,.txt" required>
                        <small class="form-text text-muted">Format: Holiday Name, Date (YYYY-MM-DD)</small>
                    </div>
                    <div class="form-group mb-3">
                        <label for="import_multiplier">Default Multiplier <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="import_multiplier" name="multiplier" 
                               step="0.1" min="1" max="5" value="2.0" required>
                    </div>
                    <div class="alert alert-info">
                        <strong>CSV Format:</strong><br>
                        Holiday Name, Date<br>
                        Eid-ul-Fitr, 2025-04-21<br>
                        Independence Day, 2025-03-26
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Import Holidays</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
function toggleStatus(configId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/vehicle/configuration/${configId}/toggle`;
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

function deleteConfig(configId) {
    if (confirm('Are you sure you want to delete this configuration?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/configuration/${configId}`;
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

function checkRate() {
    const date = $('#calc_date').val();
    
    $.get('/vehicle/api/configuration/rate-multiplier', { date: date })
        .done(function(data) {
            const result = $('#rate_result');
            let html = `
                <div class="alert alert-info mb-0">
                    <strong>Rate Multiplier: ${data.multiplier}x</strong><br>
                    Type: ${data.type.charAt(0).toUpperCase() + data.type.slice(1)}<br>
                    Date: ${data.date}
                </div>
            `;
            result.html(html);
        })
        .fail(function() {
            $('#rate_result').html('<div class="alert alert-danger mb-0">Error checking rate</div>');
        });
}
</script>
@endsection