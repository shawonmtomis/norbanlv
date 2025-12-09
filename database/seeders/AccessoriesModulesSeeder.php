<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Accessories\AccessoriesItem;
use App\Models\AccessoriesName;

class AccessoriesModulesSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Accessories Items
        $item1 = AccessoriesItem::create([
            'name' => 'Button',
            'description' => 'Plastic button',
            'is_active' => true,
        ]);
        $item2 = AccessoriesItem::create([
            'name' => 'Zipper',
            'description' => 'Metal zipper',
            'is_active' => true,
        ]);

        // Seed Accessories Names with relation
        AccessoriesName::create([
            'accessories_item_id' => $item1->id,
            'name' => 'Round Button',
            'description' => 'Small round button',
            'is_active' => true,
        ]);
        AccessoriesName::create([
            'accessories_item_id' => $item2->id,
            'name' => 'YKK Zipper',
            'description' => 'YKK branded zipper',
            'is_active' => true,
        ]);
    }
}
