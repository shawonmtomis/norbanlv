<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\System\Designation;
use App\Models\System\Department;
use App\Models\System\Location;
use App\Models\System\Factory;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDesignationRequest;
use App\Http\Requests\UpdateDesignationRequest;

class DesignationController extends Controller
{
    public function index()
    {
        $designations = Designation::with(['department.location.factory'])->paginate(15);
        return view('system.designations.index', compact('designations'));
    }

    public function store(StoreDesignationRequest $request)
    {
        Designation::create($request->validated());
        return redirect()->route('system.designations.index')->with('success', 'Designation created successfully');
    }

    public function create()
    {
        $factories = Factory::where('is_active', true)->get();
        return view('system.designations.create', compact('factories'));
    }

    public function show(Designation $designation)
    {
        $designation->load(['department.location.factory']);
        return view('system.designations.show', compact('designation'));
    }

    public function edit(Designation $designation)
    {
        $factories = Factory::where('is_active', true)->get();
        $locations = Location::where('factory_id', $designation->department->location->factory_id)
            ->where('is_active', true)
            ->get();
        $departments = Department::where('location_id', $designation->department->location_id)
            ->where('is_active', true)
            ->get();
        
        return view('system.designations.edit', compact('designation', 'factories', 'locations', 'departments'));
    }

    public function update(UpdateDesignationRequest $request, Designation $designation)
    {
        $designation->update($request->validated());
        return redirect()->route('system.designations.index')->with('success', 'Designation updated successfully');
    }

    public function destroy(Designation $designation)
    {
        $designation->delete();
        return redirect()->route('system.designations.index')->with('success','Designation deleted successfully');
    }

    /**
     * API: Get designations by department for cascading dropdown
     */
    public function getByDepartment(Department $department)
    {
        $designations = Designation::where('department_id', $department->id)
            ->where('is_active', true)
            ->select('id', 'name')
            ->get();
        
        return response()->json($designations);
    }
}
