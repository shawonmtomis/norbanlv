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
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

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
                                   value="{{ old('work_date', $dailyWork->work_date->format('Y-m-d')) }}"
                                   max="{{ date('Y-m-d') }}">
                            @error('work_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('daily_work.assign_users'))
                            <div class="col-md-6">
                                <label for="user_id" class="form-label">User <span class="text-danger">*</span></label>
                                <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
                                    <option value="">Select User</option>
                                    @foreach(\App\Models\User::where('is_active', 1)->orderBy('full_name')->get() as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $dailyWork->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->full_name }} ({{ $user->emp_id }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @else
                            <input type="hidden" name="user_id" value="{{ $dailyWork->user_id }}">
                            <div class="col-md-6">
                                <label class="form-label">User</label>
                                <input type="text" class="form-control" value="{{ $dailyWork->user->full_name }} ({{ $dailyWork->user->emp_id }})" readonly>
                            </div>
                        @endif
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="order_id" class="form-label">Order <span class="text-danger">*</span></label>
                            <select class="form-select @error('order_id') is-invalid @enderror" id="order_id" name="order_id">
                                <option value="">Select Order</option>
                                @foreach($orders as $order)
                                    <option value="{{ $order->id }}" {{ old('order_id', $dailyWork->order_id) == $order->id ? 'selected' : '' }}>
                                        {{ $order->style_number_name }}
                                    </option>
                                @endforeach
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
                                  rows="4" 
                                  placeholder="Describe the work performed...">{{ old('work_description', $dailyWork->description) }}</textarea>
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
    // Load tasks when order is selected
    $('#order_id').on('change', function() {
        const orderId = $(this).val();
        if (orderId) {
            loadTasksForOrder(orderId);
        } else {
            $('#task_id').html('<option value="">Select Order First</option>').prop('disabled', true);
        }
    });
    
    // Trigger task loading if order is already selected (for current order)
    const initialOrderId = $('#order_id').val();
    if (initialOrderId) {
        loadTasksForOrder(initialOrderId);
    }
    
    // Auto-validation for work description length
    $('#work_description').on('input', function() {
        const value = $(this).val();
        if (value.length >= 10) {
            $(this).removeClass('is-invalid');
        }
    });
    
    // Auto-resize textarea
    $('#work_description').on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
});

function loadOrders() {
    // Orders are already loaded from backend, no need for AJAX
    console.log('Orders loaded from backend');
}

function loadTasksForOrder(orderId) {
    $('#task_id').html('<option value="">Loading tasks...</option>').prop('disabled', true);
    
    $.ajax({
        url: "{{ route('daily-work.tasks.for-order') }}",
        method: 'GET',
        data: {
            order_id: orderId
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            let options = '<option value="">No Task (General Work)</option>';
            const currentTaskId = {{ $dailyWork->task_id ?? 'null' }};
            
            response.tasks.forEach(function(task) {
                if (task.allows_new_work || task.id == currentTaskId) {
                    const selected = task.id == currentTaskId ? 'selected' : '';
                    options += `<option value="${task.id}" ${selected}>${task.name} (${task.status})</option>`;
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
    const requiredFields = ['work_date', 'order_id', 'work_description'];
    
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
