<?php

namespace App\Http\Controllers\DailyWork;

use App\Http\Controllers\Controller;
use App\Models\DailyWork\DailyWork;
use App\Services\DailyWork\DailyWorkService;
use App\Services\DailyWork\TaskService;
use App\Http\Requests\DailyWork\StoreDailyWorkRequest;
use App\Http\Requests\DailyWork\UpdateDailyWorkRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DailyWorkController extends Controller
{
    protected $dailyWorkService;
    protected $taskService;

    public function __construct(DailyWorkService $dailyWorkService, TaskService $taskService)
    {
        $this->dailyWorkService = $dailyWorkService;
        $this->taskService = $taskService;
    }

    /**
     * Show daily work dashboard
     */
    public function dashboard()
    {
        try {
            $user = auth()->user();
            $isRestrictedUser = !$user->isSuperAdmin() && !$user->hasPermission('daily_work.view_all_dashboard');
            $today = now()->toDateString();
            $weekStart = now()->startOfWeek()->toDateString();
            $weekEnd = now()->endOfWeek()->toDateString();
            
            // Get dashboard data with optimized single queries
            $baseQuery = DailyWork::when($isRestrictedUser, fn($query) => $query->where('user_id', $user->id));
            
            $todayWork = (clone $baseQuery)->where('work_date', $today)->count();
            $pendingApprovals = (clone $baseQuery)->where('status', DailyWork::STATUS_SUBMITTED)->count();
            $weekHours = (clone $baseQuery)->whereBetween('work_date', [$weekStart, $weekEnd])->sum('hours_spent');

            $activeTasks = $this->taskService->getActiveTasks()->count();

            // Get recent work with minimal relationships
            $recentWork = (clone $baseQuery)
                ->with(['task:id,name,order_id', 'task.order:id,order_summary', 'user:id,full_name'])
                ->select('id', 'task_id', 'user_id', 'order_id', 'work_date', 'work_description', 'status', 'created_at')
                ->latest('work_date')
                ->limit(5)
                ->get();

            // Get tasks assigned to current user
            $myTasks = $this->taskService->getTasksForUser($user->id)->take(5);

            return view('daily_work.index', compact(
                'todayWork',
                'pendingApprovals', 
                'activeTasks',
                'weekHours',
                'recentWork',
                'myTasks'
            ));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')
                ->with('error', 'Unable to load daily work dashboard.');
        }
    }

    /**
     * Display daily work list
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', DailyWork::class);

        $user = auth()->user();
        $filters = [];

        // Permission-based filtering
        if (!$user->isSuperAdmin() && !$user->hasPermission('daily_work.view_all_entries')) {
            // Users without permission can only see their own work
            $filters['user_id'] = $user->id;
        } elseif ($user->hasPermission('daily_work.filter_by_user')) {
            // Users with permission can filter by user
            if ($request->filled('user_id')) {
                $filters['user_id'] = $request->user_id;
            }
        }

        // Apply other filters
        if ($request->filled('status')) {
            $filters['status'] = $request->status;
        }
        if ($request->filled('start_date')) {
            $filters['start_date'] = $request->start_date;
        }
        if ($request->filled('end_date')) {
            $filters['end_date'] = $request->end_date;
        }
        if ($request->filled('task_id')) {
            $filters['task_id'] = $request->task_id;
        }

        $dailyWorks = $this->dailyWorkService->getDailyWorks($filters);
        $availableTasks = $this->taskService->getAvailableTasksForUser(
            (!$user->isSuperAdmin() && !$user->hasPermission('daily_work.view_all_tasks')) ? $user->id : null
        );
        // Summary removed to avoid duplicate queries - can be added back if needed with proper caching
        
        return view('daily_work.daily_works.index', compact('dailyWorks', 'availableTasks'));
    }

    /**
     * Show form for creating daily work
     */
    public function create()
    {
        Gate::authorize('create', DailyWork::class);

        $user = auth()->user();
        $availableTasks = $this->taskService->getAvailableTasksForUser(
            $user->hasRole('User') ? $user->id : null
        );
        
        // Get orders from order_master table with limited columns
        $orders = \Cache::remember('daily_work_orders', 300, function() {
            return \DB::table('order_master')
                ->select('id', 'style_number_name', 'po_number')
                ->where(function($q) {
                    $q->where('style_number_name', '!=', '')
                      ->whereNotNull('style_number_name')
                      ->orWhere('po_number', '!=', '')
                      ->whereNotNull('po_number');
                })
                ->orderBy('style_number_name')
                ->limit(100)
                ->get();
        });

        return view('daily_work.daily_works.create', compact('availableTasks', 'orders'));
    }

    /**
     * Store new daily work
     */
    public function store(StoreDailyWorkRequest $request)
    {
        Gate::authorize('create', DailyWork::class);

        try {
            $data = $request->validated();
            
            // Set default hours_spent as 0 (will be calculated when work is completed)
            $data['hours_spent'] = 0;

            $dailyWork = $this->dailyWorkService->createDailyWork($data);

            // Auto-submit if requested
            if ($request->boolean('submit_for_approval')) {
                $this->dailyWorkService->submitDailyWork($dailyWork);
                $message = 'Daily work created and submitted for approval successfully.';
            } else {
                $message = 'Daily work created successfully.';
            }

            return redirect()->route('daily-work.daily-works.index')->with('success', $message);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show daily work details
     */
    public function show(DailyWork $dailyWork)
    {
        Gate::authorize('view', $dailyWork);

        return view('daily_work.daily_works.show', compact('dailyWork'));
    }

    /**
     * Show form for editing daily work
     */
    public function edit(DailyWork $dailyWork)
    {
        Gate::authorize('update', $dailyWork);

        if (!$dailyWork->isEditable()) {
            return redirect()->route('daily-work.daily-works.index')
                ->with('error', 'This daily work entry cannot be edited.');
        }

        $user = auth()->user();
        $availableTasks = $this->taskService->getAvailableTasksForUser(
            (!$user->isSuperAdmin() && !$user->hasPermission('daily_work.view_all_tasks')) ? $user->id : null
        );
        
        // Get orders from order_master table for editing with cache
        $orders = \Cache::remember('daily_work_orders', 300, function() {
            return \DB::table('order_master')
                ->select('id', 'style_number_name', 'po_number')
                ->where(function($q) {
                    $q->where('style_number_name', '!=', '')
                      ->whereNotNull('style_number_name')
                      ->orWhere('po_number', '!=', '')
                      ->whereNotNull('po_number');
                })
                ->orderBy('style_number_name')
                ->limit(100)
                ->get();
        });

        return view('daily_work.daily_works.edit', compact('dailyWork', 'availableTasks', 'orders'));
    }

    /**
     * Update daily work
     */
    public function update(UpdateDailyWorkRequest $request, DailyWork $dailyWork)
    {
        Gate::authorize('update', $dailyWork);

        try {
            $data = $request->validated();

            $this->dailyWorkService->updateDailyWork($dailyWork, $data);

            return redirect()->route('daily-work.daily-works.index')
                ->with('success', 'Daily work updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Submit daily work for approval
     */
    public function submit(DailyWork $dailyWork)
    {
        Gate::authorize('submit', $dailyWork);

        try {
            $this->dailyWorkService->submitDailyWork($dailyWork);

            return redirect()->route('daily-work.daily-works.index')
                ->with('success', 'Daily work submitted for approval.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Approve daily work
     */
    public function approve(Request $request, DailyWork $dailyWork)
    {
        Gate::authorize('approve', $dailyWork);

        try {
            $remarks = $request->input('remarks');
            $this->dailyWorkService->approveDailyWork($dailyWork, $remarks);

            return redirect()->route('daily-work.approvals')
                ->with('success', 'Daily work approved successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject daily work
     */
    public function reject(Request $request, DailyWork $dailyWork)
    {
        Gate::authorize('approve', $dailyWork);

        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        try {
            $this->dailyWorkService->rejectDailyWork(
                $dailyWork, 
                $request->rejection_reason
            );

            return redirect()->route('daily-work.approvals')
                ->with('success', 'Daily work rejected.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show pending approvals
     */
    public function approvals()
    {
        Gate::authorize('viewApprovals', DailyWork::class);

        $pendingApprovals = $this->dailyWorkService->getPendingApprovals();

        return view('daily_work.approvals', compact('pendingApprovals'));
    }

    /**
     * Bulk approve daily works
     */
    public function bulkApprove(Request $request)
    {
        Gate::authorize('viewApprovals', DailyWork::class);

        $request->validate([
            'daily_work_ids' => 'required|array',
            'daily_work_ids.*' => 'integer|exists:daily_works,id',
            'remarks' => 'nullable|string|max:1000'
        ]);

        try {
            $approved = $this->dailyWorkService->bulkApprove(
                $request->daily_work_ids,
                $request->remarks
            );

            return redirect()->route('daily-work.approvals')
                ->with('success', "Successfully approved {$approved} daily work entries.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Bulk reject daily works
     */
    public function bulkReject(Request $request)
    {
        Gate::authorize('viewApprovals', DailyWork::class);

        $request->validate([
            'daily_work_ids' => 'required|array',
            'daily_work_ids.*' => 'integer|exists:daily_works,id',
            'rejection_reason' => 'required|string|max:1000'
        ]);

        try {
            $rejected = $this->dailyWorkService->bulkReject(
                $request->daily_work_ids,
                $request->rejection_reason
            );

            return redirect()->route('daily-work.approvals')
                ->with('success', "Successfully rejected {$rejected} daily work entries.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete daily work
     */
    public function destroy(DailyWork $dailyWork)
    {
        Gate::authorize('delete', $dailyWork);

        if (!$dailyWork->isEditable()) {
            return redirect()->route('daily-work.daily-works.index')
                ->with('error', 'This daily work entry cannot be deleted.');
        }

        $dailyWork->delete();

        return redirect()->route('daily-work.daily-works.index')
            ->with('success', 'Daily work deleted successfully.');
    }

    /**
     * Get user daily summary (AJAX)
     */
    public function getUserSummary(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $summary = $this->dailyWorkService->getUserDailySummary(
            $request->user_id,
            $request->start_date,
            $request->end_date
        );

        return response()->json($summary);
    }
}