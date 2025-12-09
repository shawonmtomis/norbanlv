<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\GssPpStatus;

class GssPpStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Awaiting Approval', 'description' => 'GSS/PP sample awaiting buyer approval', 'is_active' => true],
            ['name' => 'Under Review', 'description' => 'Currently under buyer review', 'is_active' => true],
            ['name' => 'Approved', 'description' => 'GSS/PP status approved', 'is_active' => true],
            ['name' => 'Conditionally Approved', 'description' => 'Approved with minor changes required', 'is_active' => true],
            ['name' => 'Rejected', 'description' => 'GSS/PP rejected', 'is_active' => false],
        ];

        foreach ($statuses as $status) {
            GssPpStatus::create($status);
        }
    }
}
