<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\BlackSsFitStatus;

class BlackSsFitStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Measurement Pending', 'description' => 'Awaiting measurements for black SS/fit sample', 'is_active' => true],
            ['name' => 'Cutting', 'description' => 'Fabric cutting in progress', 'is_active' => true],
            ['name' => 'Sewing', 'description' => 'Sample sewing in progress', 'is_active' => true],
            ['name' => 'Fit Trial', 'description' => 'Ready for fit trial', 'is_active' => true],
            ['name' => 'Approved', 'description' => 'Black SS/fit approved', 'is_active' => true],
            ['name' => 'Discontinued', 'description' => 'Sample discontinued', 'is_active' => false],
        ];

        foreach ($statuses as $status) {
            BlackSsFitStatus::create($status);
        }
    }
}
