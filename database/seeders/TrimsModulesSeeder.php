<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trims\TrimStatus;

class TrimsModulesSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Required', 'description' => 'Trim item is required for production', 'is_active' => true],
            ['name' => 'Optional', 'description' => 'Optional trim that can be excluded', 'is_active' => true],
            ['name' => 'Pending Approval', 'description' => 'Awaiting QA or merchandising approval', 'is_active' => true],
            ['name' => 'Approved', 'description' => 'Approved for use', 'is_active' => true],
            ['name' => 'Rejected', 'description' => 'Rejected due to quality or compliance issues', 'is_active' => false],
            ['name' => 'Discontinued', 'description' => 'No longer sourced or in use', 'is_active' => false],
        ];

        foreach ($statuses as $status) {
            TrimStatus::create($status);
        }
    }
}
