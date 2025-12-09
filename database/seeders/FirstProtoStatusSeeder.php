<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\FirstProtoStatus;

class FirstProtoStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Not Started', 'description' => 'First/Proto sample not started yet', 'is_active' => true],
            ['name' => 'In Development', 'description' => 'Currently developing first/proto sample', 'is_active' => true],
            ['name' => 'Ready for Review', 'description' => 'Sample ready for buyer review', 'is_active' => true],
            ['name' => 'Approved', 'description' => 'First/Proto approved', 'is_active' => true],
            ['name' => 'On Hold', 'description' => 'Sample development on hold', 'is_active' => false],
        ];

        foreach ($statuses as $status) {
            FirstProtoStatus::create($status);
        }
    }
}
