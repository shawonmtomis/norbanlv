<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Accessories\AccessoriesUnit;

class AccessoriesUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            [
                'name' => 'PCS',
                'description' => 'Individual piece or item',
                'is_active' => true,
            ],
            [
                'name' => 'DZN',
                'description' => '12 pieces',
                'is_active' => true,
            ],
            [
                'name' => 'GROSS',
                'description' => '144 pieces (12 dozens)',
                'is_active' => true,
            ],
            [
                'name' => 'LBS',
                'description' => 'Pound measurement',
                'is_active' => true,
            ],
            [
                'name' => 'YDS',
                'description' => 'Linear yard measurement',
                'is_active' => true,
            ],
            [
                'name' => 'CON',
                'description' => 'Container measurement',
                'is_active' => true,
            ],
            [
                'name' => 'SQM',
                'description' => 'Square meter measurement',
                'is_active' => true,
            ],
        ];

        foreach ($units as $unit) {
            AccessoriesUnit::firstOrCreate(
                ['name' => $unit['name']],
                $unit
            );
        }
    }
}