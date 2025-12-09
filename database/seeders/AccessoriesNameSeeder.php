<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Accessories\AccessoriesName;

class AccessoriesNameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = \App\Models\Accessories\AccessoriesItem::all();
        foreach ($items as $item) {
            AccessoriesName::create([
                'accessories_item_id' => $item->id,
                'name' => $item->name . ' Name',
                'description' => 'Accessories name for ' . $item->name,
                'is_active' => true,
            ]);
        }
    }
}
