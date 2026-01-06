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
                ['name' => 'NOT Submitted', 'description' => 'Bulk hanger not submitted yet', 'is_active' => true],
                ['name' => 'COMMENTS PENDING', 'description' => 'Awaiting comments on bulk hanger', 'is_active' => true],
                ['name' => 'APPROVED', 'description' => 'Bulk hanger approved for further processing', 'is_active' => true],
                ['name' => 'RREJECTED', 'description' => 'Bulk hanger rejected - rework needed', 'is_active' => true],
                ['name' => 'RESUBMITTED', 'description' => 'Bulk hanger has been resubmitted', 'is_active' => true],
            ];

        foreach ($statuses as $status) {
            BulkHangerStatus::create($status);
        }
    }
}
