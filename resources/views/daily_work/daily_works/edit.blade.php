@extends('layouts.vertical', ['title' => 'Edit Daily Work Entry'])

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Daily Work Entry</h5>
                    <a href="{{ route('daily-work.daily-works.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('daily-work.daily-works.update', $dailyWork) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="work_date" class="form-label">Work Date <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control @error('work_date') is-invalid @enderror" 
                                   id="work_date" 
                                   name="work_date" 
                                   value="{{ old('work_date', $dailyWork->work_date) }}"
                                   max="{{ date('Y-m-d') }}">
                            @error('work_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="hours_worked" class="form-label">Hours Worked <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control @error('hours_worked') is-invalid @enderror" 
                                   id="hours_worked" 
                                   name="hours_worked" 
                                   value="{{ old('hours_worked', $dailyWork->hours_worked) }}"
                                   min="0.5" 
                                   max="12" 
                                   step="0.5">
                            @error('hours_worked')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="order_id" class="form-label">Order <span class="text-danger">*</span></label>
                            <select class="form-select @error('order_id') is-invalid @enderror" id="order_id" name="order_id">
                                <option value="">Select Order</option>
                                @if($dailyWork->order)
                                    <option value="{{ $dailyWork->order->id }}" selected>
                                        {{ $dailyWork->order->style_number_name ?? 'Order #' . $dailyWork->order->id }}
                                    </option>
                                @endif
                            </select>
                            @error('order_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="task_id" class="form-label">Task (Optional)</label>
                            <select class="form-select @error('task_id') is-invalid @enderror" id="task_id" name="task_id">
                                <option value="">No Task (General Work)</option>
                                @if($dailyWork->task)
                                    <option value="{{ $dailyWork->task->id }}" selected>
                                        {{ $dailyWork->task->name }}
                                    </option>
                                @endif
                            </select>
                            @error('task_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="work_description" class="form-label">Work Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('work_description') is-invalid @enderror" 
                                  id="work_description" 
                                  name="work_description" 
                                  rows="4">{{ old('work_description', $dailyWork->work_description) }}</textarea>
                        @error('work_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back();">
                            <i class="bi bi-x-lg"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Update Daily Work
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
    // Load orders and tasks similar to create form
    loadOrders();
    
    $('#order_id').on('change', function() {
        const orderId = $(this).val();
        if (orderId) {
            loadTasksForOrder(orderId);
        } else {
            $('#task_id').html('<option value="">Select Order First</option>');
        }
    });
    
    // Load tasks for current order
    @if($dailyWork->order_id)
        loadTasksForOrder({{ $dailyWork->order_id }});
    @endif
});

function loadOrders() {
    $.ajax({
        url: '/daily-work/ajax/orders/active',
        method: 'GET',
        success: function(response) {
            let options = '<option value="">Select Order</option>';
            const currentOrderId = {{ $dailyWork->order_id ?? 'null' }};
            
            response.orders.forEach(function(order) {
                const selected = order.id == currentOrderId ? 'selected' : '';
                options += `<option value="${order.id}" ${selected}>${order.name}</option>`;
            });
            $('#order_id').html(options);
        }
    });
}

function loadTasksForOrder(orderId) {
    $.ajax({
        url: `/daily-work/tasks/order/${orderId}`,
        method: 'GET',
        success: function(response) {
            let options = '<option value="">No Task (General Work)</option>';
            const currentTaskId = {{ $dailyWork->task_id ?? 'null' }};
            
            response.tasks.forEach(function(task) {
                if (task.allows_new_work || task.id == currentTaskId) {
                    const selected = task.id == currentTaskId ? 'selected' : '';
                    options += `<option value="${task.id}" ${selected}>${task.name} (${task.status})</option>`;
                }
            });
            $('#task_id').html(options);
        }
    });
}
</script>
@endpush