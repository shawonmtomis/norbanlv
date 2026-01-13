<?php

namespace App\Http\Controllers\DailyWork;

use App\Http\Controllers\Controller;
use App\Models\DailyWork\PerformanceReview;
use App\Services\DailyWork\PerformanceReviewService;
use App\Http\Requests\DailyWork\StorePerformanceReviewRequest;
use App\Http\Requests\DailyWork\UpdatePerformanceReviewRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PerformanceReviewController extends Controller
{
    protected $performanceReviewService;

    public function __construct(PerformanceReviewService $performanceReviewService)
    {
        $this->performanceReviewService = $performanceReviewService;
    }

    /**
     * Display performance reviews list
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', PerformanceReview::class);

        $filters = [];

        // Apply filters
        if ($request->filled('user_id')) {
            $filters['user_id'] = $request->user_id;
        }
        if ($request->filled('status')) {
            $filters['status'] = $request->status;
        }
        if ($request->filled('period_from')) {
            $filters['period_from'] = $request->period_from;
        }
        if ($request->filled('period_to')) {
            $filters['period_to'] = $request->period_to;
        }

        $reviews = $this->performanceReviewService->getReviews($filters);
        $summary = $this->performanceReviewService->getReviewsSummary($filters);

        return view('daily_work.performance_reviews.index', compact('reviews', 'summary'));
    }

    /**
     * Show form for creating performance review
     */
    public function create(Request $request)
    {
        Gate::authorize('create', PerformanceReview::class);

        $userId = $request->input('user_id');

        return view('daily_work.performance_reviews.create', compact('userId'));
    }

    /**
     * Store new performance review
     */
    public function store(StorePerformanceReviewRequest $request)
    {
        Gate::authorize('create', PerformanceReview::class);

        try {
            $review = $this->performanceReviewService->createReview($request->validated());

            return redirect()->route('daily-work.performance-reviews.index')
                ->with('success', 'Performance review created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show performance review details
     */
    public function show(PerformanceReview $performanceReview)
    {
        Gate::authorize('view', $performanceReview);

        return view('daily_work.performance_reviews.show', compact('performanceReview'));
    }

    /**
     * Show form for editing performance review
     */
    public function edit(PerformanceReview $performanceReview)
    {
        Gate::authorize('update', $performanceReview);

        return view('daily_work.performance_reviews.edit', compact('performanceReview'));
    }

    /**
     * Update performance review
     */
    public function update(UpdatePerformanceReviewRequest $request, PerformanceReview $performanceReview)
    {
        Gate::authorize('update', $performanceReview);

        try {
            $this->performanceReviewService->updateReview($performanceReview, $request->validated());

            return redirect()->route('daily-work.performance-reviews.index')
                ->with('success', 'Performance review updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete performance review
     */
    public function destroy(PerformanceReview $performanceReview)
    {
        Gate::authorize('delete', $performanceReview);

        try {
            $this->performanceReviewService->deleteReview($performanceReview);

            return redirect()->route('daily-work.performance-reviews.index')
                ->with('success', 'Performance review deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Get user performance metrics (AJAX)
     */
    public function getUserMetrics(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'period_from' => 'nullable|date',
            'period_to' => 'nullable|date|after_or_equal:period_from',
        ]);

        $metrics = $this->performanceReviewService->getUserPerformanceMetrics(
            $request->user_id,
            $request->period_from,
            $request->period_to
        );

        return response()->json($metrics);
    }

    /**
     * Generate auto review based on user's work history
     */
    public function generateAutoReview(Request $request)
    {
        Gate::authorize('create', PerformanceReview::class);

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'period_from' => 'required|date',
            'period_to' => 'required|date|after_or_equal:period_from',
            'review_type' => 'required|in:daily,weekly,monthly',
        ]);

        try {
            $review = $this->performanceReviewService->generateAutoReview(
                $request->user_id,
                $request->period_from,
                $request->period_to,
                $request->review_type
            );

            return redirect()->route('daily-work.performance-reviews.show', $review)
                ->with('success', 'Auto-generated performance review created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Get performance trends for dashboard (AJAX)
     */
    public function getPerformanceTrends(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'period_from' => 'nullable|date',
            'period_to' => 'nullable|date|after_or_equal:period_from',
            'review_type' => 'nullable|in:daily,weekly,monthly',
        ]);

        $trends = $this->performanceReviewService->getPerformanceTrends(
            $request->user_id,
            $request->period_from,
            $request->period_to,
            $request->review_type
        );

        return response()->json($trends);
    }
}