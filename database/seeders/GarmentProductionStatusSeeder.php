<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Productions\GarmentProductionStatus;

class GarmentProductionStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name'=>'Not Started','description'=>'Production has not started yet','is_active'=>true],
            ['name'=>'Cutting Running','description'=>'Fabric cutting is in progress','is_active'=>true],
            ['name'=>'Print/Embr Running','description'=>'Print or embroidery is in progress','is_active'=>true],
            ['name'=>'Sewing Running','description'=>'Garment sewing is in progress','is_active'=>true],
            ['name'=>'Sewing Complete','description'=>'Garment sewing completed','is_active'=>true],
            ['name'=>'Sewing ShortFALL','description'=>'Sewing has shortfall or issue','is_active'=>false],
            ['name'=>'Other Alert!!','description'=>'Other alerts or exceptions','is_active'=>true],
        ];


        foreach ($statuses as $status) {
            GarmentProductionStatus::create($status);
        }
    }
}
