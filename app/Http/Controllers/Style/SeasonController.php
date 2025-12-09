<?php

namespace App\Http\Controllers\Style;

use App\Http\Controllers\Controller;
use App\Models\Style\Season;
use App\Http\Requests\Style\StoreSeasonRequest;
use App\Http\Requests\Style\UpdateSeasonRequest;
use Illuminate\Http\Request;

class SeasonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $seasons = Season::orderBy('start_date', 'desc')->get();
        return view('apps.style.seasons.index', compact('seasons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('apps.style.seasons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSeasonRequest $request)
    {
        Season::create($request->validated());

        return redirect()->route('style.seasons.index')
            ->with('success', 'Season created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Season $season)
    {
        return view('apps.style.seasons.show', compact('season'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Season $season)
    {
        return view('apps.style.seasons.edit', compact('season'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSeasonRequest $request, Season $season)
    {
        $season->update($request->validated());

        return redirect()->route('style.seasons.index')
            ->with('success', 'Season updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Season $season)
    {
        $season->delete();

        return redirect()->route('style.seasons.index')
            ->with('success', 'Season deleted successfully.');
    }
}
