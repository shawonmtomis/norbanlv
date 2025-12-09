<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Accessories\AccessoriesItem;
use App\Models\AccessoriesName;

class AccessoriesNamesSeeder extends Seeder
{
    public function run(): void
    {
        // For each AccessoriesItem, create a related AccessoriesName
        $items = AccessoriesItem::all();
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
