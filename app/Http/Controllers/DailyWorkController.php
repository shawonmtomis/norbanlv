<?php

namespace App\Http\Controllers;

use App\Http\Requests\DailyWork\StoreDailyWorkRequest;
use App\Http\Requests\DailyWork\UpdateDailyWorkRequest;
use App\Models\DailyWork;
use App\Models\OrderMaster;
use App\Models\User;
use App\Services\DailyWorkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DailyWorkController extends Controller
{
    protected $dailyWorkService;

    public function __construct(DailyWorkService $dailyWorkService)
    {
        $this->dailyWorkService = $dailyWorkService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', DailyWork::class);

        $filters = $request->only(['status', 'order_id', 'date_from', 'date_to']);
        $works = $this->dailyWorkService->getUserWorks(auth()->user(), $filters);
        
        // Get orders for the modal form
        $orders = OrderMaster::select('id', 'style_number_name')
            ->whereNotNull('style_number_name')
            ->orderBy('style_number_name')
            ->get();

        // Get users if has permission to create for others
        $users = collect();
        if (auth()->user()->can('createForOthers', DailyWork::class)) {
            $users = User::select('id', 'name', 'emp_id')
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        return view('daily-work.index', compact('works', 'orders', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDailyWorkRequest $request)
    {
        try {
            $data = $request->validated();
            
            // Debug logging
            \Log::info('DailyWork store attempt', [
                'user_id' => auth()->id(),
                'data' => $data,
                'has_user_id' => isset($data['user_id'])
            ]);
            
            // Ensure user_id is set
            if (!isset($data['user_id'])) {
                $data['user_id'] = auth()->id();
            }
            
            $work = $this->dailyWorkService->createWork($data);

            return response()->json([
                'success' => true,
                'message' => 'Daily work created successfully.',
                'data' => $work->load(['order', 'user'])
            ]);
        } catch (\Exception $e) {
            \Log::error('DailyWork creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create daily work: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(DailyWork $dailyWork)
    {
        $this->authorize('view', $dailyWork);

        if (request()->ajax()) {
            return response()->json([
                'id' => $dailyWork->id,
                'order_id' => $dailyWork->order_id,
                'work_date' => $dailyWork->work_date->format('Y-m-d'),
                'description' => $dailyWork->description
            ]);
        }

        $dailyWork->load(['order', 'user', 'approvedBy']);

        return view('daily-work.show', compact('dailyWork'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDailyWorkRequest $request, DailyWork $dailyWork)
    {
        try {
            $dailyWork->update($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Daily work updated successfully.',
                'data' => $dailyWork->load(['order', 'user'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update daily work: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DailyWork $dailyWork)
    {
        // Check if user owns the work or has permission to delete others' work
        if (auth()->id() !== $dailyWork->user_id && !auth()->user()->hasPermission('daily-work.delete')) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own work, or you need permission to delete others\' work.'
            ], 403);
        }

        // Check if work is in a state that allows deletion (typically only pending/draft status)
        if ($dailyWork->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete work that is still pending. Completed or approved work cannot be deleted.'
            ], 400);
        }

        try {
            $dailyWork->delete();

            return response()->json([
                'success' => true,
                'message' => 'Daily work deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete daily work: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Finish a work entry
     */
    public function finish(DailyWork $dailyWork)
    {
        // Check if user owns the work or has permission to manage others' work
        if (auth()->id() !== $dailyWork->user_id && !auth()->user()->hasPermission('daily-work.approve')) {
            return response()->json([
                'success' => false,
                'message' => 'You can only finish your own work, or you need permission to manage others\' work.'
            ], 403);
        }

        try {
            $work = $this->dailyWorkService->finishWork($dailyWork);

            return response()->json([
                'success' => true,
                'message' => 'Work finished successfully.',
                'data' => $work->load(['order', 'user'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Show team works
     */
    public function team(Request $request)
    {
        $this->authorize('viewTeam', DailyWork::class);

        $filters = $request->only(['user_id', 'department_id', 'designation_id', 'order_id', 'status', 'date_from', 'date_to']);
        $works = $this->dailyWorkService->getTeamWorks($filters);

        $users = User::select('id', 'name', 'emp_id')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('daily-work.team', compact('works', 'users'));
    }

    /**
     * Show approvals page
     */
    public function approvals(Request $request)
    {
        $this->authorize('approve', DailyWork::class);

        $filters = $request->only(['user_id', 'department_id', 'designation_id', 'order_id', 'date_from', 'date_to']);
        $works = $this->dailyWorkService->getTeamWorksForApproval($filters);

        $users = User::select('id', 'name', 'emp_id')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('daily-work.approvals', compact('works', 'users'));
    }

    /**
     * Approve work
     */
    public function approve(DailyWork $dailyWork)
    {
        // Check basic approval permission
        if (!auth()->user()->hasPermission('daily-work.approve')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to approve work.'
            ], 403);
        }

        // Check if work can be approved
        if (!$dailyWork->canBeApproved()) {
            return response()->json([
                'success' => false,
                'message' => 'This work cannot be approved. Only completed work can be approved.'
            ], 400);
        }

        // Check if trying to approve own work
        if (auth()->id() === $dailyWork->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot approve your own work.'
            ], 400);
        }

        try {
            $work = $this->dailyWorkService->approveWork($dailyWork, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Work approved successfully.',
                'data' => $work->load(['order', 'user', 'approvedBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Reject work
     */
    public function reject(DailyWork $dailyWork)
    {
        // Check basic approval permission
        if (!auth()->user()->hasPermission('daily-work.approve')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to reject work.'
            ], 403);
        }

        // Check if work can be approved/rejected
        if (!$dailyWork->canBeApproved()) {
            return response()->json([
                'success' => false,
                'message' => 'This work cannot be rejected. Only completed work can be rejected.'
            ], 400);
        }

        // Check if trying to reject own work
        if (auth()->id() === $dailyWork->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot reject your own work.'
            ], 400);
        }

        try {
            $work = $this->dailyWorkService->rejectWork($dailyWork, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Work rejected successfully.',
                'data' => $work->load(['order', 'user', 'approvedBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Show reports page
     */
    public function reports()
    {
        $this->authorize('viewReports', DailyWork::class);

        return view('daily-work.reports.index');
    }

    /**
     * Daily report
     */
    public function dailyReport(Request $request)
    {
        $this->authorize('viewReports', DailyWork::class);

        $request->validate([
            'date' => 'required|date'
        ]);

        $works = $this->dailyWorkService->getDailyReport($request->date);

        return view('daily-work.reports.daily', compact('works'));
    }

    /**
     * Monthly report
     */
    public function monthlyReport(Request $request)
    {
        $this->authorize('viewReports', DailyWork::class);

        $request->validate([
            'year' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'month' => 'required|integer|min:1|max:12'
        ]);

        $works = $this->dailyWorkService->getMonthlyReport($request->year, $request->month);

        return view('daily-work.reports.monthly', compact('works'));
    }

    /**
     * User-wise report
     */
    public function userReport(Request $request)
    {
        $this->authorize('viewReports', DailyWork::class);

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from'
        ]);

        $works = $this->dailyWorkService->getUserWiseReport(
            $request->user_id, 
            $request->date_from, 
            $request->date_to
        );

        $user = User::find($request->user_id);

        return view('daily-work.reports.user', compact('works', 'user'));
    }

    /**
     * Order-wise report
     */
    public function orderReport(Request $request)
    {
        $this->authorize('viewReports', DailyWork::class);

        $request->validate([
            'order_id' => 'required|integer|exists:order_master,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from'
        ]);

        $works = $this->dailyWorkService->getOrderWiseReport(
            $request->order_id, 
            $request->date_from, 
            $request->date_to
        );

        $order = OrderMaster::find($request->order_id);

        return view('daily-work.reports.order', compact('works', 'order'));
    }
}