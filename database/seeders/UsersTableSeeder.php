<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\System\Factory;
use App\Models\System\Location;
use App\Models\System\Department;
use App\Models\System\Designation;
use Illuminate\Database\Seeder;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user and attach Super Admin role
        $adminUser = User::create([
            'emp_id' => 'EMP0001',
            'full_name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@norbanlv.com',
            'phone' => '+880 1700-000000',
            'address' => 'Dhaka, Bangladesh',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'is_active' => true,
            'factory_id' => Factory::first()?->id,
            'location_id' => Location::first()?->id,
            'department_id' => Department::first()?->id,
            'designation_id' => Designation::first()?->id,
            'remember_token' => Str::random(10),
        ]);
        // Attach Super Admin role if it exists
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        if ($superAdminRole) {
            $adminUser->roles()->attach($superAdminRole->id);
        }

        // Create test users
        $factories = Factory::where('is_active', true)->get();
        
        for ($i = 2; $i <= 21; $i++) {
            $factory = $factories->random();
            $location = Location::where('factory_id', $factory->id)->where('is_active', true)->inRandomOrder()->first();
            $department = $location ? Department::where('location_id', $location->id)->where('is_active', true)->inRandomOrder()->first() : null;
            $designation = $department ? Designation::where('department_id', $department->id)->where('is_active', true)->inRandomOrder()->first() : null;
            
            $firstName = fake()->firstName();
            $lastName = fake()->lastName();
            $username = strtolower($firstName . '.' . $lastName . rand(1, 999));
            
            User::create([
                'emp_id' => 'EMP' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'full_name' => $firstName . ' ' . $lastName,
                'username' => $username,
                'email' => fake()->unique()->safeEmail(),
                'phone' => fake()->phoneNumber(),
                'address' => fake()->address(),
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => fake()->boolean(90),
                'factory_id' => $factory->id,
                'location_id' => $location?->id,
                'department_id' => $department?->id,
                'designation_id' => $designation?->id,
                'remember_token' => Str::random(10),
            ]);
        }
    }
}
