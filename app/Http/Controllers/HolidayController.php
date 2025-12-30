<?php
namespace App\Http\Controllers;


use App\Models\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller {
    public function index() {
        $holidays = Holiday::orderBy('date')->get();
        return view('holidays.index', compact('holidays'));
    }
    public function create() {
        return view('holidays.create');
    }
    public function store(Request $request) {
        $request->validate(['date'=>'required|date','name'=>'required']);
        Holiday::create($request->all());
        return redirect()->route('holidays.index');
    }
    public function edit(Holiday $holiday) {
        return view('holidays.edit', compact('holiday'));
    }
    public function update(Request $request, Holiday $holiday) {
        $request->validate(['date'=>'required|date','name'=>'required']);
        $holiday->update($request->all());
        return redirect()->route('holidays.index');
    }
    public function destroy(Holiday $holiday) {
        $holiday->delete();
        return redirect()->route('holidays.index');
    }
}
