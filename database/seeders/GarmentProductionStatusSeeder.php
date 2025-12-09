<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Productions\GarmentProductionStatus;

class GarmentProductionStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'Cutting', 'description' => 'Fabric cutting in progress', 'is_active' => true],
            ['name' => 'Sewing', 'description' => 'Garment sewing in progress', 'is_active' => true],
            ['name' => 'Finishing', 'description' => 'Garment finishing and ironing', 'is_active' => true],
            ['name' => 'Quality Check', 'description' => 'Final quality inspection in progress', 'is_active' => true],
            ['name' => 'Packaging', 'description' => 'Garment packaging in progress', 'is_active' => true],
            ['name' => 'Completed', 'description' => 'Garment production completed', 'is_active' => true],
        ];

        foreach ($statuses as $status) {
            GarmentProductionStatus::create($status);
        }
    }
}
