<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\System\Department;
use App\Models\System\Location;
use App\Models\System\Factory;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with(['location.factory'])->paginate(15);
        return view('system.departments.index', compact('departments'));
    }

    public function getByLocation(Location $location)
    {
        return response()->json($location->departments()->get(['id', 'name']));
    }

    public function create()
    {
        $factories = Factory::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();
        return view('system.departments.create', compact('factories', 'locations'));
    }

    public function store(StoreDepartmentRequest $request)
    {
        Department::create($request->validated());
        return redirect()->route('system.departments.index')->with('success', 'Department created successfully');
    }

    public function show(Department $department)
    {
        $department->load(['location.factory', 'designations']);
        return view('system.departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        $factories = Factory::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();
        return view('system.departments.edit', compact('department', 'factories', 'locations'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());
        return redirect()->route('system.departments.index')->with('success', 'Department updated successfully');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('system.departments.index')->with('success','Department deleted successfully');
    }
}
