<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Role;
use App\Models\User;

class EnsureSuperAdminRole extends Command
{
    protected $signature = 'roles:ensure-super-admin {user=1}';
    protected $description = 'Ensure the Super Admin role is attached to a user (defaults to id 1).';

    public function handle()
    {
        $userId = (int) $this->argument('user');
        $user = User::find($userId);
        if (!$user) {
            $this->error("User id {$userId} not found.");
            return 1;
        }
        $role = Role::where('name', 'Super Admin')->first();
        if (!$role) {
            $this->error('Super Admin role not found. Ensure roles have been seeded.');
            return 1;
        }
        if ($user->roles()->where('role_id', $role->id)->exists()) {
            $this->info('User already has Super Admin role assigned.');
            return 0;
        }
        $user->roles()->attach($role->id);
        $this->info("Assigned Super Admin role (id {$role->id}) to user id {$user->id}.");
        return 0;
    }
}
