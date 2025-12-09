<?php

namespace App\Http\Controllers;

use App\Models\DepreciationRegister;
use App\Models\Assets\Asset;
use Illuminate\Http\Request;

/**
 * DepreciationController
 *
 * Provides basic views for depreciation configuration and schedules. This
 * skeleton allows creating a depreciation register for an asset. Schedule
 * generation and calculation of NBV are not included.
 */
class DepreciationController extends Controller
{
    public function index()
    {
        $registers = DepreciationRegister::with('asset')->orderByDesc('id')->paginate(20);
        return view('depreciation.index', compact('registers'));
    }
    public function create()
    {
        $assets = Asset::orderBy('name')->get();
        return view('depreciation.create', compact('assets'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id'           => 'required|exists:assets,id',
            'method'             => 'required|in:straight_line,declining_balance',
            'cost'               => 'required|numeric|min:0',
            'useful_life_months' => 'required|integer|min:1',
            'residual_value'     => 'required|numeric|min:0',
            'start_date'         => 'required|date',
        ]);
        DepreciationRegister::create($validated);
        return redirect()->route('depreciation.index')->with('ok','Depreciation register created');
    }

    public function show($id)
    {
        $register = DepreciationRegister::with('asset.department')->findOrFail($id);
        
        // Calculate depreciation schedule
        $schedule = $this->calculateDepreciationSchedule($register);
        
        return view('depreciation.show', compact('register', 'schedule'));
    }

    public function edit($id)
    {
        $register = DepreciationRegister::findOrFail($id);
        $assets = Asset::orderBy('name')->get();
        return view('depreciation.edit', compact('register', 'assets'));
    }

    public function update(Request $request, $id)
    {
        $register = DepreciationRegister::findOrFail($id);
        
        $validated = $request->validate([
            'asset_id'           => 'required|exists:assets,id',
            'method'             => 'required|in:straight_line,declining_balance',
            'cost'               => 'required|numeric|min:0',
            'useful_life_months' => 'required|integer|min:1',
            'residual_value'     => 'required|numeric|min:0',
            'start_date'         => 'required|date',
        ]);
        
        $register->update($validated);
        return redirect()->route('depreciation.index')->with('ok','Depreciation register updated successfully');
    }

    public function destroy($id)
    {
        $register = DepreciationRegister::findOrFail($id);
        $register->delete();
        return redirect()->route('depreciation.index')->with('ok','Depreciation register deleted successfully');
    }

    /**
     * Calculate depreciation schedule for a register
     */
    private function calculateDepreciationSchedule(DepreciationRegister $register)
    {
        $schedule = [];
        $depreciableAmount = $register->cost - $register->residual_value;
        $monthlyDepreciation = $depreciableAmount / $register->useful_life_months;
        $accumulatedDepreciation = 0;
        $bookValue = $register->cost;

        for ($month = 1; $month <= $register->useful_life_months; $month++) {
            $date = $register->start_date->copy()->addMonths($month - 1);
            
            if ($register->method === 'straight_line') {
                $depreciation = $monthlyDepreciation;
            } else { // declining_balance
                $rate = 2 / $register->useful_life_months; // Double declining
                $depreciation = $bookValue * $rate;
                if ($bookValue - $depreciation < $register->residual_value) {
                    $depreciation = $bookValue - $register->residual_value;
                }
            }

            $accumulatedDepreciation += $depreciation;
            $bookValue -= $depreciation;

            $schedule[] = [
                'month' => $month,
                'date' => $date,
                'depreciation' => $depreciation,
                'accumulated_depreciation' => $accumulatedDepreciation,
                'book_value' => max($bookValue, $register->residual_value)
            ];

            if ($bookValue <= $register->residual_value) {
                break;
            }
        }

        return $schedule;
    }
}