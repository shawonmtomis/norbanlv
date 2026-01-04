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
            [
                'name' => 'Prod. File Given',
                'description' => 'Production file has been submitted to the production team and is ready for processing',
                'is_active' => true
            ],
            [
                'name' => 'Prod. File Not Given',
                'description' => 'Production file has not yet been submitted and production cannot start',
                'is_active' => true
            ],
        ];

        foreach ($statuses as $status) {
            ProductionFileStatus::create($status);
        }
    }
}
