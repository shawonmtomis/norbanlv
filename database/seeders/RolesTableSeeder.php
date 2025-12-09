<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin role with all permissions
        $superAdmin = Role::create([
            'name' => 'Super Admin',
            'description' => 'Has full access to all modules and features',
        ]);
        $superAdmin->permissions()->attach(Permission::all());

        // Create Admin role with most permissions
        $admin = Role::create([
            'name' => 'Admin',
            'description' => 'Has access to most features except sensitive settings',
        ]);
        $adminPermissions = Permission::whereNotIn('name', [
            'settings.manage',
            'roles.delete',
            'permissions.delete',
        ])->get();
        $admin->permissions()->attach($adminPermissions);

        // Create Manager role
        $manager = Role::create([
            'name' => 'Manager',
            'description' => 'Can manage users, assets, and view reports',
        ]);
        $managerPermissions = Permission::where('name', 'like', 'users.%')
            ->orWhere('name', 'like', 'assets.%')
            ->orWhere('name', 'like', 'departments.%')
            ->orWhere('name', 'like', 'designations.%')
            ->orWhere('name', 'like', 'reports.%')
            ->get();
        $manager->permissions()->attach($managerPermissions);

        // Create Employee role (View only)
        $employee = Role::create([
            'name' => 'Employee',
            'description' => 'Basic user with view-only access',
        ]);
        $employeePermissions = Permission::where('name', 'like', '%.view')->get();
        $employee->permissions()->attach($employeePermissions);

        // Create Asset Manager role
        $assetManager = Role::create([
            'name' => 'Asset Manager',
            'description' => 'Can manage assets, maintenance, and related modules',
        ]);
        $assetManagerPermissions = Permission::where('name', 'like', 'assets.%')
            ->orWhere('name', 'like', 'asset_types.%')
            ->orWhere('name', 'like', 'vendors.%')
            ->orWhere('name', 'like', 'maintenance.%')
            ->orWhere('name', 'like', 'audit.%')
            ->get();
        $assetManager->permissions()->attach($assetManagerPermissions);
    }
}
