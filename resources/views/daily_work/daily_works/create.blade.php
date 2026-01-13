@extends('layouts.vertical', ['title' => 'Add Daily Work Entry'])

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Add Daily Work Entry</h5>
                    <a href="{{ route('daily-work.daily-works.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('daily-work.daily-works.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="work_date" class="form-label">Work Date <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control @error('work_date') is-invalid @enderror" 
                                   id="work_date" 
                                   name="work_date" 
                                   value="{{ old('work_date', date('Y-m-d')) }}"
                                   max="{{ date('Y-m-d') }}">
                            @error('work_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        @if(auth()->user()->role !== 'User')
                            <div class="col-md-6">
                                <label for="user_id" class="form-label">User <span class="text-danger">*</span></label>
                                <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
                                    <option value="">Select User</option>
                                    <!-- Users will be populated via AJAX or passed from controller -->
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="order_id" class="form-label">Order <span class="text-danger">*</span></label>
                            <select class="form-select @error('order_id') is-invalid @enderror" id="order_id" name="order_id">
                                <option value="">Select Order</option>
                                <!-- Orders will be populated via AJAX -->
                            </select>
                            @error('order_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="task_id" class="form-label">Task (Optional)</label>
                            <select class="form-select @error('task_id') is-invalid @enderror" id="task_id" name="task_id" disabled>
                                <option value="">Select Order First</option>
                            </select>
                            @error('task_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="hours_worked" class="form-label">Hours Worked <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('hours_worked') is-invalid @enderror" 
                               id="hours_worked" 
                               name="hours_worked" 
                               value="{{ old('hours_worked') }}"
                               min="0.5" 
                               max="12" 
                               step="0.5"
                               placeholder="e.g., 8.5">
                        @error('hours_worked')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Enter hours in decimal format (e.g., 8.5 for 8 hours 30 minutes)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="work_description" class="form-label">Work Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('work_description') is-invalid @enderror" 
                                  id="work_description" 
                                  name="work_description" 
                                  rows="4" 
                                  placeholder="Describe the work performed...">{{ old('work_description') }}</textarea>
                        @error('work_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Minimum 10 characters required</div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back();">
                            <i class="bi bi-x-lg"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Save Daily Work
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Load orders on page load
    loadOrders();
    
    // Load tasks when order is selected
    $('#order_id').on('change', function() {
        const orderId = $(this).val();
        if (orderId) {
            loadTasksForOrder(orderId);
        } else {
            $('#task_id').html('<option value="">Select Order First</option>').prop('disabled', true);
        }
    });
    
    // Validate hours input
    $('#hours_worked').on('input', function() {
        const value = parseFloat($(this).val());
        if (value < 0.5) {
            $(this).val(0.5);
        } else if (value > 12) {
            $(this).val(12);
        }
    });
    
    // Auto-resize textarea
    $('#work_description').on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
});

function loadOrders() {
    $.ajax({
        url: '/api/orders/active',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            let options = '<option value="">Select Order</option>';
            response.orders.forEach(function(order) {
                options += `<option value="${order.id}">${order.name}</option>`;
            });
            $('#order_id').html(options);
        },
        error: function() {
            $('#order_id').html('<option value="">Error loading orders</option>');
        }
    });
}

function loadTasksForOrder(orderId) {
    $('#task_id').html('<option value="">Loading tasks...</option>').prop('disabled', true);
    
    $.ajax({
        url: `/daily-work/tasks/order/${orderId}`,
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            let options = '<option value="">No Task (General Work)</option>';
            response.tasks.forEach(function(task) {
                if (task.allows_new_work) {
                    options += `<option value="${task.id}">${task.name} (${task.status})</option>`;
                }
            });
            $('#task_id').html(options).prop('disabled', false);
        },
        error: function() {
            $('#task_id').html('<option value="">Error loading tasks</option>').prop('disabled', false);
        }
    });
}

// Form validation before submit
$('form').on('submit', function(e) {
    let isValid = true;
    const requiredFields = ['work_date', 'order_id', 'hours_worked', 'work_description'];
    
    requiredFields.forEach(function(fieldName) {
        const field = $(`[name="${fieldName}"]`);
        if (!field.val() || field.val().trim() === '') {
            isValid = false;
            field.addClass('is-invalid');
        } else {
            field.removeClass('is-invalid');
        }
    });
    
    // Validate work description length
    const description = $('#work_description').val();
    if (description && description.length < 10) {
        isValid = false;
        $('#work_description').addClass('is-invalid');
    }
    
    if (!isValid) {
        e.preventDefault();
        alert('Please fill in all required fields correctly.');
    }
});
</script>
@endpush