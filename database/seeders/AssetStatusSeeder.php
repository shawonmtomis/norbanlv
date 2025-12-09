<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder for the asset_statuses table.
 */
class AssetStatusSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('asset_statuses')->insert([
            ['code' => 'in_stock', 'label' => 'In Stock', 'is_final' => false, 'visible' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'assigned', 'label' => 'Assigned', 'is_final' => false, 'visible' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'in_maintenance', 'label' => 'In Maintenance', 'is_final' => false, 'visible' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'retired', 'label' => 'Retired', 'is_final' => true, 'visible' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'lost', 'label' => 'Lost', 'is_final' => true, 'visible' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'disposed', 'label' => 'Disposed', 'is_final' => true, 'visible' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}