<?php

namespace Database\Factories\System;

use App\Models\System\Factory as FactoryModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class FactoryFactory extends Factory
{
    protected $model = FactoryModel::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'code' => strtoupper($this->faker->bothify('FCT###')),
            'description' => $this->faker->sentence(),
            'active' => $this->faker->boolean(90),
        ];
    }
}
