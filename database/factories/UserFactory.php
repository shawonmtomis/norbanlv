<?php

namespace Database\Factories;

use App\Models\System\Factory;
use App\Models\System\Location;
use App\Models\System\Department;
use App\Models\System\Designation;
use Illuminate\Database\Eloquent\Factories\Factory as BaseFactory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends BaseFactory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $factory = Factory::where('is_active', true)->inRandomOrder()->first();
        $location = $factory ? Location::where('factory_id', $factory->id)->where('is_active', true)->inRandomOrder()->first() : null;
        $department = $location ? Department::where('location_id', $location->id)->where('is_active', true)->inRandomOrder()->first() : null;
        $designation = $department ? Designation::where('department_id', $department->id)->where('is_active', true)->inRandomOrder()->first() : null;
        
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();
        $username = strtolower($firstName . '.' . $lastName);
        
        return [
            'emp_id' => 'EMP' . fake()->unique()->numberBetween(1000, 9999),
            'full_name' => $firstName . ' ' . $lastName,
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'username' => $username . fake()->unique()->numberBetween(1, 999),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'factory_id' => $factory?->id,
            'location_id' => $location?->id,
            'department_id' => $department?->id,
            'designation_id' => $designation?->id,
            'is_active' => fake()->boolean(90),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
