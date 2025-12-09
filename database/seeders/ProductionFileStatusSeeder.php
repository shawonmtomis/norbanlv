<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Productions\ProductionFileStatus;

class ProductionFileStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'Awaiting Input', 'description' => 'Production file awaiting necessary input data', 'is_active' => true],
            ['name' => 'In Progress', 'description' => 'Production file is currently being processed', 'is_active' => true],
            ['name' => 'Under Review', 'description' => 'Production file under review by supervisor', 'is_active' => true],
            ['name' => 'Approved', 'description' => 'Production file has been approved', 'is_active' => true],
            ['name' => 'On Hold', 'description' => 'Production file temporarily on hold', 'is_active' => true],
        ];

        foreach ($statuses as $status) {
            ProductionFileStatus::create($status);
        }
    }
}
