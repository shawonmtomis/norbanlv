<?php

namespace App\Http\Controllers\DailyWork;

use App\Http\Controllers\Controller;
use App\Models\DailyWork\Task;
use App\Services\DailyWork\TaskService;
use App\Http\Requests\DailyWork\StoreTaskRequest;
use App\Http\Requests\DailyWork\UpdateTaskRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * Display tasks list
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Task::class);

        $query = Task::with(['order', 'assignedTo', 'creator'])
            ->orderByDesc('created_at');

        // Apply filters
        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->boolean('active_orders_only')) {
            $query->whereHas('order', function ($q) {
                $q->where('status', 'active');
            });
        }

        $tasks = $query->paginate(15)->withQueryString();
        
        // Get summary using the service
        $filters = [];
        if ($request->filled('order_id')) {
            $filters['order_id'] = $request->order_id;
        }
        if ($request->filled('assigned_to')) {
            $filters['assigned_to'] = $request->assigned_to;
        }
        if ($request->filled('status')) {
            $filters['status'] = $request->status;
        }
        if ($request->boolean('active_orders_only')) {
            $filters['active_orders_only'] = true;
        }
        
        $summary = $this->taskService->getTasksSummary($filters);

        return view('daily_work.tasks.index', compact('tasks', 'summary'));
    }

    /**
     * Show form for creating task
     */
    public function create()
    {
        Gate::authorize('create', Task::class);

        return view('daily_work.tasks.create');
    }

    /**
     * Store new task
     */
    public function store(StoreTaskRequest $request)
    {
        Gate::authorize('create', Task::class);

        try {
            $task = $this->taskService->createTask($request->validated());

            return redirect()->route('daily-work.tasks.index')
                ->with('success', 'Task created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show task details
     */
    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        $progressSummary = $this->taskService->getTaskProgressSummary($task);

        return view('daily_work.tasks.show', compact('task', 'progressSummary'));
    }

    /**
     * Show form for editing task
     */
    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        return view('daily_work.tasks.edit', compact('task'));
    }

    /**
     * Update task
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);

        try {
            $this->taskService->updateTask($task, $request->validated());

            return redirect()->route('daily-work.tasks.index')
                ->with('success', 'Task updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Complete task
     */
    public function complete(Task $task)
    {
        Gate::authorize('update', $task);

        try {
            $this->taskService->completeTask($task);

            return redirect()->route('daily-work.tasks.index')
                ->with('success', 'Task marked as completed.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Assign task to user
     */
    public function assign(Request $request, Task $task)
    {
        Gate::authorize('assign', $task);

        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        try {
            $this->taskService->assignTask($task, $request->user_id);

            return redirect()->route('daily-work.tasks.show', $task)
                ->with('success', 'Task assigned successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Unassign task
     */
    public function unassign(Task $task)
    {
        Gate::authorize('assign', $task);

        try {
            $this->taskService->unassignTask($task);

            return redirect()->route('daily-work.tasks.show', $task)
                ->with('success', 'Task unassigned successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete task
     */
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        try {
            $this->taskService->deleteTask($task);

            return redirect()->route('daily-work.tasks.index')
                ->with('success', 'Task deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Get tasks for order (AJAX)
     */
    public function getTasksForOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer|exists:order_master,id'
        ]);

        $tasks = $this->taskService->getTasksForOrder($request->input('order_id'));

        return response()->json([
            'tasks' => $tasks->map(function ($task) {
                return [
                    'id' => $task->id,
                    'name' => $task->name,
                    'status' => $task->status,
                    'assigned_to' => $task->assignedTo ? $task->assignedTo->name : null,
                    'allows_new_work' => $task->allowsNewWork(),
                ];
            })
        ]);
    }

    /**
     * Get available tasks for user (AJAX)
     */
    public function getAvailableTasksForUser(Request $request)
    {
        $userId = $request->input('user_id');
        
        if ($userId) {
            $request->validate([
                'user_id' => 'integer|exists:users,id'
            ]);
        }

        $tasks = $this->taskService->getAvailableTasksForUser($userId);

        return response()->json([
            'tasks' => $tasks->map(function ($task) {
                return [
                    'id' => $task->id,
                    'name' => $task->name,
                    'order' => $task->order ? [
                        'id' => $task->order->id,
                        'name' => $task->order->style_number_name ?? 'Order #' . $task->order->id,
                    ] : null,
                    'status' => $task->status,
                    'assigned_to' => $task->assignedTo ? $task->assignedTo->name : 'Unassigned',
                ];
            })
        ]);
    }
}