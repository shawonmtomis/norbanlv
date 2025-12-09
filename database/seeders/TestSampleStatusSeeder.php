<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\TestSampleStatus;

class TestSampleStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Pending Submission', 'description' => 'Test sample not yet submitted', 'is_active' => true],
            ['name' => 'Under Testing', 'description' => 'Sample currently undergoing testing', 'is_active' => true],
            ['name' => 'Lab Test Complete', 'description' => 'Laboratory testing completed', 'is_active' => true],
            ['name' => 'Passed', 'description' => 'Test sample passed all criteria', 'is_active' => true],
            ['name' => 'Failed', 'description' => 'Test sample did not pass', 'is_active' => false],
        ];

        foreach ($statuses as $status) {
            TestSampleStatus::create($status);
        }
    }
}
