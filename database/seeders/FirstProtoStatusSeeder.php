<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\FirstProtoStatus;

class FirstProtoStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'NOT Submitted', 'description' => 'First/Proto sample has not yet been submitted to the buyer', 'is_active' => true],
            ['name' => 'COMMENTS PENDING', 'description' => 'First/Proto sample submitted and buyer comments or feedback are pending', 'is_active' => true],
            ['name' => 'APPROVED', 'description' => 'First/Proto sample has been approved by the buyer', 'is_active' => true],
            ['name' => 'REJECTED', 'description' => 'First/Proto sample has been rejected and requires revision', 'is_active' => true],
            ['name' => 'RESUBMITTED', 'description' => 'First/Proto sample has been revised and resubmitted to the buyer', 'is_active' => true],
        ];


        foreach ($statuses as $status) {
            FirstProtoStatus::create($status);
        }
    }
}
