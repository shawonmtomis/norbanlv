<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SampleStatus\PrintEmbrSoffStatus;

class PrintEmbrSoffStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name'=>'NOT Submitted','description'=>'The item has not been submitted yet','is_active'=>true],
            ['name'=>'COMMENTS PENDING','description'=>'Waiting for comments or feedback','is_active'=>true],
            ['name'=>'APPROVED','description'=>'The item has been approved','is_active'=>true],
            ['name'=>'REJECTED','description'=>'The item has been rejected','is_active'=>false],
            ['name'=>'RESUBMITTED','description'=>'The item has been resubmitted after corrections','is_active'=>true],
        ];

        foreach ($statuses as $status) {
            PrintEmbrSoffStatus::create($status);
        }
    }
}
