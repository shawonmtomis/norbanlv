<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\System\Factory;
use App\Models\System\Location;
use App\Models\System\Department;
use App\Models\System\Designation;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with(['factoryRelation', 'location', 'department', 'designation']);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('emp_id', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Factory filter
        if ($request->filled('factory_id')) {
            $query->where('factory_id', $request->factory_id);
        }

        // Location filter
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        // Department filter
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Designation filter
        if ($request->filled('designation_id')) {
            $query->where('designation_id', $request->designation_id);
        }

        // Status filter
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $users = $query->latest()->get();
        
        // Get filter options
        $factories = Factory::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        $designations = Designation::where('is_active', true)->get();
        
        return view('users.index', compact('users', 'factories', 'locations', 'departments', 'designations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $factories = Factory::where('is_active', true)->get();
        $roles = \App\Models\Role::all();
        
        return view('users.create', compact('factories', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        
        // Hash the password
        $validated['password'] = Hash::make($validated['password']);
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('users', 'public');
        }
        
        $user = User::create($validated);
        
        // Attach roles if provided
        if ($request->has('roles')) {
            $user->roles()->sync($request->roles);
        }
        
        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load(['factoryRelation', 'location', 'department', 'designation', 'roles']);
        
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $factories = Factory::where('is_active', true)->get();
        $roles = \App\Models\Role::all();
        
        $locations = collect();
        $departments = collect();
        
        if ($user->factory_id) {
            $locations = Location::where('factory_id', $user->factory_id)
                ->where('is_active', true)
                ->get();
        }
        
        if ($user->location_id) {
            $departments = Department::where('location_id', $user->location_id)
                ->where('is_active', true)
                ->get();
        }
        
        $designations = collect();
        if ($user->department_id) {
            $designations = Designation::where('department_id', $user->department_id)
                ->where('is_active', true)
                ->get();
        }
        
        $user->load('roles');
        
        return view('users.edit', compact('user', 'factories', 'locations', 'departments', 'designations', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();
        
        // Only hash password if it's being updated
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
        
        // Handle photo upload and clean up old one
        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $validated['photo'] = $request->file('photo')->store('users', 'public');
        }
        
        $user->update($validated);
        
        // Sync roles if provided
        if ($request->has('roles')) {
            $user->roles()->sync($request->roles);
        } else {
            $user->roles()->detach();
        }
        
        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Remove stored photo if exists
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }
        $user->delete();
        
        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
