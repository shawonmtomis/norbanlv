<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\BaseHangerStatus;

class BaseHangerStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'NOT Submitted', 'description' => 'Base hanger sample has not yet been submitted to the buyer', 'is_active' => true],
            ['name' => 'COMMENTS PENDING', 'description' => 'Base hanger sample submitted and buyer comments or feedback are pending', 'is_active' => true],
            ['name' => 'APPROVED', 'description' => 'Base hanger sample has been approved by the buyer', 'is_active' => true],
            ['name' => 'REJECTED', 'description' => 'Base hanger sample has been rejected and requires correction', 'is_active' => true],
            ['name' => 'RESUBMITTED', 'description' => 'Base hanger sample has been revised and resubmitted to the buyer', 'is_active' => true],
        ];

        foreach ($statuses as $status) {
            BaseHangerStatus::create($status);
        }
    }
}
