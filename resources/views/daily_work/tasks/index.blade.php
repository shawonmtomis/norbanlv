@extends('layouts.vertical', ['title' => 'Tasks Management'])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Tasks Management</h1>
            <div class="btn-group" role="group">
                @can('create', App\Models\DailyWork\Task::class)
                    <a href="{{ route('daily-work.tasks.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus"></i> Create Task
                    </a>
                @endcan
                <a href="{{ route('daily-work.dashboard') }}" class="btn btn-secondary">
                    <i class="ti ti-dashboard"></i> Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
@if($summary)
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Total Tasks</h6>
                <h4>{{ $summary['total_tasks'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6>In Progress</h6>
                <h4>{{ $summary['in_progress_tasks'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Completed</h6>
                <h4>{{ $summary['completed_tasks'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6>Unassigned</h6>
                <h4>{{ $summary['unassigned_tasks'] }}</h4>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('daily-work.tasks.index') }}">
            <div class="row">
                <div class="col-md-3">
                    <label for="order_id" class="form-label">Order</label>
                    <select class="form-select" id="order_id" name="order_id">
                        <option value="">All Orders</option>
                        <!-- Orders will be populated -->
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="assigned_to" class="form-label">Assigned To</label>
                    <select class="form-select" id="assigned_to" name="assigned_to">
                        <option value="">All Users</option>
                        <!-- Users will be populated -->
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Active Orders Only</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="active_orders_only" name="active_orders_only" value="1" {{ request('active_orders_only') ? 'checked' : '' }}>
                        <label class="form-check-label" for="active_orders_only">
                            Active Orders Only
                        </label>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('daily-work.tasks.index') }}" class="btn btn-secondary">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tasks Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="tasksTable">
                <thead>
                    <tr>
                        <th>Task Name</th>
                        <th>Order</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Progress</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>
                                <strong>{{ $task->name }}</strong>
                                @if($task->description)
                                    <br><small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                @if($task->order)
                                    {{ $task->order->style_number_name ?? 'Order #' . $task->order->id }}
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($task->assignedTo)
                                    {{ $task->assignedTo->name }}
                                @else
                                    <span class="text-muted">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </td>
                            <td>
                                @if($task->priority)
                                    <span class="badge bg-{{ $task->priority === 'urgent' ? 'danger' : ($task->priority === 'high' ? 'warning' : ($task->priority === 'medium' ? 'info' : 'secondary')) }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($task->due_date)
                                    {{ $task->due_date->format('M d, Y') }}
                                    @if($task->due_date < now() && $task->status !== 'completed')
                                        <br><small class="text-danger">Overdue</small>
                                    @endif
                                @else
                                    <span class="text-muted">No Due Date</span>
                                @endif
                            </td>
                            <td>
                                @if($task->estimated_hours)
                                    <small>{{ $task->getCompletionPercentage() }}%</small>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $task->getCompletionPercentage() }}%"></div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    @can('view', $task)
                                        <a href="{{ route('daily-work.tasks.show', $task) }}" class="btn btn-outline-info btn-sm" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                    @endcan
                                    
                                    @can('update', $task)
                                        <a href="{{ route('daily-work.tasks.edit', $task) }}" class="btn btn-outline-warning btn-sm" title="Edit">
                                            <i class="ti ti-pencil"></i>
                                        </a>
                                    @endcan
                                    
                                    @can('assign', $task)
                                        <button type="button" class="btn btn-outline-success btn-sm" onclick="showAssignModal({{ $task->id }}, '{{ $task->name }}')" title="Assign">
                                            <i class="ti ti-user-plus"></i>
                                        </button>
                                    @endcan
                                    
                                    @can('delete', $task)
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteTask({{ $task->id }})" title="Delete">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No tasks found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $tasks->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteTask(taskId) {
    if (confirm('Are you sure you want to delete this task?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/daily-work/tasks/${taskId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function showAssignModal(taskId, taskName) {
    // Implementation for assignment modal would go here
    alert(`Assignment feature for task "${taskName}" would open here`);
}
</script>
@endpush