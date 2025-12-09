<?php

namespace Database\Factories\System;

use App\Models\System\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

class LocationFactory extends Factory
{
    protected $model = Location::class;

    public function definition(): array
    {
        return [
            'factory_id' => null,
            'name' => $this->faker->city(),
            'address' => $this->faker->address(),
            'active' => $this->faker->boolean(90),
        ];
    }
}
