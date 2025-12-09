<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\PrintEmbrSoffStatus;

class PrintEmbrSoffStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Awaiting Design', 'description' => 'Waiting for print/embroidery design approval', 'is_active' => true],
            ['name' => 'In Production', 'description' => 'Print/embroidery sign-off in production', 'is_active' => true],
            ['name' => 'Quality Check', 'description' => 'Under quality inspection', 'is_active' => true],
            ['name' => 'Approved', 'description' => 'Print/embr. sign-off approved', 'is_active' => true],
            ['name' => 'Rework Required', 'description' => 'Needs corrections', 'is_active' => false],
        ];

        foreach ($statuses as $status) {
            PrintEmbrSoffStatus::create($status);
        }
    }
}
