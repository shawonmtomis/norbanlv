<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\WeekendHolidayConfig;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConfigurationController extends Controller
{
    /**
     * Display configuration settings
     */
    public function index(): View
    {
        $weekends = WeekendHolidayConfig::where('type', 'weekend')->get();
        $holidays = WeekendHolidayConfig::where('type', 'holiday')
                                      ->orderBy('date', 'desc')
                                      ->get();

        return view('vehicle.configuration.index', compact('weekends', 'holidays'));
    }

    /**
     * Store weekend configuration
     */
    public function storeWeekend(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'day_of_week' => 'required|integer|min:0|max:6',
            'multiplier' => 'required|numeric|min:1|max:5',
            'extra_rate' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        WeekendHolidayConfig::create([
            'type' => 'weekend',
            'name' => $request->name,
            'day_of_week' => $request->day_of_week,
            'multiplier' => $request->multiplier,
            'extra_rate' => $request->extra_rate ?? 0,
            'is_active' => true,
            'notes' => $request->notes,
        ]);

        return redirect()->route('vehicle.configuration.index')
            ->with('success', 'Weekend configuration saved successfully.');
    }

    /**
     * Store holiday configuration
     */
    public function storeHoliday(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date|after_or_equal:today',
            'multiplier' => 'required|numeric|min:1|max:5',
            'extra_rate' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        WeekendHolidayConfig::create([
            'type' => 'holiday',
            'name' => $request->name,
            'date' => $request->date,
            'multiplier' => $request->multiplier,
            'extra_rate' => $request->extra_rate ?? 0,
            'is_active' => true,
            'notes' => $request->notes,
        ]);

        return redirect()->route('vehicle.configuration.index')
            ->with('success', 'Holiday configuration saved successfully.');
    }

    /**
     * Toggle configuration status
     */
    public function toggleStatus(WeekendHolidayConfig $config): RedirectResponse
    {
        $config->update(['is_active' => !$config->is_active]);

        return redirect()->route('vehicle.configuration.index')
            ->with('success', 'Configuration status updated successfully.');
    }

    /**
     * Delete configuration
     */
    public function destroy(WeekendHolidayConfig $config): RedirectResponse
    {
        $config->delete();

        return redirect()->route('vehicle.configuration.index')
            ->with('success', 'Configuration deleted successfully.');
    }

    /**
     * Get rate multiplier for a specific date (API)
     */
    public function getRateMultiplier(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $date = $request->date;
        $multiplier = WeekendHolidayConfig::getRateMultiplier($date);
        $isWeekend = WeekendHolidayConfig::isWeekend($date);
        $isHoliday = WeekendHolidayConfig::isHoliday($date);

        return response()->json([
            'date' => $date,
            'multiplier' => $multiplier,
            'is_weekend' => $isWeekend,
            'is_holiday' => $isHoliday,
            'type' => $isHoliday ? 'holiday' : ($isWeekend ? 'weekend' : 'regular'),
        ]);
    }

    /**
     * Bulk import holidays from CSV
     */
    public function importHolidays(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
            'multiplier' => 'required|numeric|min:1|max:5',
        ]);

        $file = $request->file('file');
        $multiplier = $request->multiplier;
        $imported = 0;

        if (($handle = fopen($file->getRealPath(), "r")) !== FALSE) {
            // Skip header row
            fgetcsv($handle);
            
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if (count($data) >= 2) {
                    $name = $data[0];
                    $date = $data[1];
                    
                    if (strtotime($date)) {
                        WeekendHolidayConfig::firstOrCreate(
                            [
                                'type' => 'holiday',
                                'date' => date('Y-m-d', strtotime($date)),
                            ],
                            [
                                'name' => $name,
                                'multiplier' => $multiplier,
                                'extra_rate' => 0,
                                'is_active' => true,
                            ]
                        );
                        $imported++;
                    }
                }
            }
            fclose($handle);
        }

        return redirect()->route('vehicle.configuration.index')
            ->with('success', "Successfully imported {$imported} holidays.");
    }
}