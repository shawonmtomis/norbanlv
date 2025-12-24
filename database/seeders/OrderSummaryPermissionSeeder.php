<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSummaryPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roleId = 1; // Admin example

        $columns = array_map(fn($c)=> $c['field'], config('order_summary.columns'));

        foreach ($columns as $col) {
            DB::table('field_permissions')->updateOrInsert(
                ['role_id' => $roleId, 'column_name' => $col],
                ['can_view' => true, 'can_edit' => true, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
