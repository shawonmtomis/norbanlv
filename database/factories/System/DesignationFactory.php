<?php

namespace Database\Factories\System;

use App\Models\System\Designation;
use Illuminate\Database\Eloquent\Factories\Factory;

class DesignationFactory extends Factory
{
    protected $model = Designation::class;

    public function definition(): array
    {
        return [
            'department_id' => null,
            'name' => $this->faker->jobTitle(),
            'level' => (string) $this->faker->numberBetween(1,5),
            'active' => $this->faker->boolean(90),
        ];
    }
}
