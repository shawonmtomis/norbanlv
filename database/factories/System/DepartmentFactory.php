<?php

namespace Database\Factories\System;

use App\Models\System\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->company(),
            'description' => $this->faker->sentence(),
            'active' => $this->faker->boolean(90),
        ];
    }
}
