<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\TestSampleStatus;

class TestSampleStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            [
                'name' => 'NOT Submitted',
                'description' => 'Test sample has not yet been submitted to the laboratory',
                'is_active' => true
            ],
            [
                'name' => 'COMMENTS PENDING',
                'description' => 'Test sample submitted and laboratory comments or results are pending',
                'is_active' => true
            ],
            [
                'name' => 'APPROVED',
                'description' => 'Test sample has been approved after successfully meeting all laboratory requirements',
                'is_active' => true
            ],
            [
                'name' => 'REJECTED',
                'description' => 'Test sample has been rejected due to non-compliance with laboratory test standards',
                'is_active' => true
            ],
            [
                'name' => 'RESUBMITTED',
                'description' => 'Test sample has been revised and resubmitted for laboratory re-testing',
                'is_active' => true
            ],
        ];

        foreach ($statuses as $status) {
            TestSampleStatus::create($status);
        }
    }
}
