<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PriceAndPurchase\PriceStatus;
use App\Models\PriceAndPurchase\ShortOrderStatus;

class PriceAndPurchaseModulesSeeder extends Seeder
{
    public function run(): void
    {
        // Price Statuses
        PriceStatus::create(['name' => 'CONFIRMED', 'description' => 'Price has been confirmed.', 'is_active' => true]);
        PriceStatus::create(['name' => 'NOT CONFIRMED', 'description' => 'Price has not been confirmed yet.', 'is_active' => true]);
        PriceStatus::create(['name' => 'OFFER PENDING', 'description' => 'Price offer is pending.', 'is_active' => false]);

        // Short Order Statuses
        ShortOrderStatus::create(['name' => 'Received', 'description' => 'Short order received from customer', 'is_active' => true]);
        ShortOrderStatus::create(['name' => 'Processing', 'description' => 'Short order is being processed', 'is_active' => true]);
        ShortOrderStatus::create(['name' => 'Completed', 'description' => 'Short order completed successfully', 'is_active' => true]);
        ShortOrderStatus::create(['name' => 'Cancelled', 'description' => 'Short order cancelled', 'is_active' => false]);
    }
}
