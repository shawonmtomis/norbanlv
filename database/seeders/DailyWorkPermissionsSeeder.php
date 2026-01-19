<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class DailyWorkPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'daily-work.view' => 'View daily work',
            'daily-work.create' => 'Create daily work',
            'daily-work.create-for-others' => 'Create daily work for other users',
            'daily-work.view-team' => 'View team daily work',
            'daily-work.approve' => 'Approve daily work',
            'daily-work.view-report' => 'View daily work reports',
        ];

        $createdPermissions = [];
        foreach ($permissions as $name => $description) {
            $permission = Permission::firstOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
            $createdPermissions[] = $permission;
        }

        // Assign permissions to roles
        $adminRole = Role::where('name', 'Admin')->first();
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        $managerRole = Role::where('name', 'Manager')->first();
        $employeeRole = Role::where('name', 'Employee')->first();

        // Super Admin gets all permissions
        if ($superAdminRole) {
            foreach ($createdPermissions as $permission) {
                if (!$superAdminRole->permissions->contains($permission)) {
                    $superAdminRole->permissions()->attach($permission);
                }
            }
        }

        // Admin gets most permissions
        if ($adminRole) {
            $adminPermissionNames = [
                'daily-work.view',
                'daily-work.create',
                'daily-work.view-team',
                'daily-work.approve',
                'daily-work.view-report',
            ];
            foreach ($createdPermissions as $permission) {
                if (in_array($permission->name, $adminPermissionNames) && !$adminRole->permissions->contains($permission)) {
                    $adminRole->permissions()->attach($permission);
                }
            }
        }

        // Manager can approve and view team work
        if ($managerRole) {
            $managerPermissionNames = [
                'daily-work.view',
                'daily-work.create',
                'daily-work.view-team',
                'daily-work.approve',
                'daily-work.view-report',
            ];
            foreach ($createdPermissions as $permission) {
                if (in_array($permission->name, $managerPermissionNames) && !$managerRole->permissions->contains($permission)) {
                    $managerRole->permissions()->attach($permission);
                }
            }
        }

        // Employee can only view and create their own work
        if ($employeeRole) {
            $employeePermissionNames = [
                'daily-work.view',
                'daily-work.create',
            ];
            foreach ($createdPermissions as $permission) {
                if (in_array($permission->name, $employeePermissionNames) && !$employeeRole->permissions->contains($permission)) {
                    $employeeRole->permissions()->attach($permission);
                }
            }
        }

        $this->command->info('Daily Work permissions seeded successfully!');
    }
}