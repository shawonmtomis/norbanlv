<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\FfpStatus;

class FfpStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Not Started', 'description' => 'FFP sample not yet started', 'is_active' => true],
            ['name' => 'In Progress', 'description' => 'FFP sample in production', 'is_active' => true],
            ['name' => 'Completed', 'description' => 'FFP sample completed', 'is_active' => true],
            ['name' => 'Approved', 'description' => 'FFP approved for bulk production', 'is_active' => true],
            ['name' => 'Cancelled', 'description' => 'FFP cancelled', 'is_active' => false],
        ];

        foreach ($statuses as $status) {
            FfpStatus::create($status);
        }
    }
}
