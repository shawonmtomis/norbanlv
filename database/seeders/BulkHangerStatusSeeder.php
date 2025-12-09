<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BulkHanger\BulkHangerStatus;

class BulkHangerStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'Awaiting Bulk', 'description' => 'Awaiting bulk production', 'is_active' => true],
            ['name' => 'In Production', 'description' => 'Bulk production in progress', 'is_active' => true],
            ['name' => 'Quality Check', 'description' => 'Bulk quality inspection ongoing', 'is_active' => true],
            ['name' => 'Approved', 'description' => 'Bulk hanger approved for shipment', 'is_active' => true],
            ['name' => 'Rejected', 'description' => 'Bulk hanger rejected - rework required', 'is_active' => true],
        ];

        foreach ($statuses as $status) {
            BulkHangerStatus::create($status);
        }
    }
}
