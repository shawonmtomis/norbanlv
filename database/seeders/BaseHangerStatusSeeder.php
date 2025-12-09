<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\BaseHangerStatus;

class BaseHangerStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Pending', 'description' => 'Base hanger sample is pending', 'is_active' => true],
            ['name' => 'In Progress', 'description' => 'Currently working on base hanger', 'is_active' => true],
            ['name' => 'Completed', 'description' => 'Base hanger sample completed', 'is_active' => true],
            ['name' => 'Approved', 'description' => 'Base hanger approved by buyer', 'is_active' => true],
            ['name' => 'Rejected', 'description' => 'Base hanger rejected - needs revision', 'is_active' => false],
        ];

        foreach ($statuses as $status) {
            BaseHangerStatus::create($status);
        }
    }
}
