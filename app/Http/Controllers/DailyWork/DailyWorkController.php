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
            $isUser = $user->hasRole('User');
            $today = now()->toDateString();
            $weekStart = now()->startOfWeek()->toDateString();
            $weekEnd = now()->endOfWeek()->toDateString();
            
            // Get dashboard data with optimized queries
            $todayWork = DailyWork::where('work_date', $today)
                ->when($isUser, fn($query) => $query->where('user_id', $user->id))
                ->count();

            $pendingApprovals = DailyWork::where('status', DailyWork::STATUS_SUBMITTED)
                ->when($isUser, fn($query) => $query->where('user_id', $user->id))
                ->count();

            $activeTasks = $this->taskService->getActiveTasks()->count();

            $weekHours = DailyWork::whereBetween('work_date', [$weekStart, $weekEnd])
                ->when($isUser, fn($query) => $query->where('user_id', $user->id))
                ->sum('hours_spent');

            // Get recent work with proper relationships
            $recentWork = DailyWork::with(['task.order', 'user', 'approver'])
                ->when($isUser, fn($query) => $query->where('user_id', $user->id))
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

        // Role-based filtering
        if ($user->hasRole('User')) {
            // Users can only see their own work
            $filters['user_id'] = $user->id;
        } elseif ($user->hasRole(['Supervisor', 'Admin'])) {
            // Supervisors and Admins can filter by user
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
            $user->hasRole('User') ? $user->id : null
        );
        $summary = $this->dailyWorkService->getDailyWorksSummary($filters);

        return view('daily_work.daily_works.index', compact('dailyWorks', 'availableTasks', 'summary'));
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

        return view('daily_work.daily_works.create', compact('availableTasks'));
    }

    /**
     * Store new daily work
     */
    public function store(StoreDailyWorkRequest $request)
    {
        Gate::authorize('create', DailyWork::class);

        try {
            $data = $request->validated();
            
            // For regular users, force user_id to be themselves
            if (auth()->user()->hasRole('User')) {
                $data['user_id'] = auth()->id();
            }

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
            $user->hasRole('User') ? $user->id : null
        );

        return view('daily_work.daily_works.edit', compact('dailyWork', 'availableTasks'));
    }

    /**
     * Update daily work
     */
    public function update(UpdateDailyWorkRequest $request, DailyWork $dailyWork)
    {
        Gate::authorize('update', $dailyWork);

        try {
            $data = $request->validated();
            
            // For regular users, force user_id to be themselves
            if (auth()->user()->hasRole('User')) {
                $data['user_id'] = auth()->id();
            }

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