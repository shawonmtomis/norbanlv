<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Style\OrderType;
use App\Models\Style\Item;
use App\Models\Style\Season;

class StyleModulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // --- Create Order Types (New addition based on user request) ---
        OrderType::create(['name' => 'Capacity Assignment', 'description' => 'Order type for capacity reservation.', 'is_active' => true]);
        OrderType::create(['name' => 'Buying File', 'description' => 'Order placed based on buying file.', 'is_active' => true]);
        OrderType::create(['name' => 'BLOCK', 'description' => 'Order block stage.', 'is_active' => true]);
        OrderType::create(['name' => 'BLOCK NOS', 'description' => 'Order block without style confirmation.', 'is_active' => true]);
        OrderType::create(['name' => 'Confirmed PO', 'description' => 'Purchase Order confirmed.', 'is_active' => true]);
        OrderType::create(['name' => 'HOLD', 'description' => 'Order on hold.', 'is_active' => true]);
        OrderType::create(['name' => 'Cancelled', 'description' => 'Order cancelled.', 'is_active' => true]);
        OrderType::create(['name' => 'Cancelled + Liability', 'description' => 'Order cancelled with liability.', 'is_active' => true]);
        OrderType::create(['name' => 'DEVELOPMENT', 'description' => 'Development stage order.', 'is_active' => true]);
        OrderType::create(['name' => 'SMS', 'description' => 'Salesman sample order.', 'is_active' => true]);
        OrderType::create(['name' => 'PRICE ONLY', 'description' => 'Only price shared, no order placed.', 'is_active' => true]);
        OrderType::create(['name' => 'DROPPED', 'description' => 'Order dropped by buyer or vendor.', 'is_active' => true]);
        OrderType::create(['name' => 'Other', 'description' => 'Other types of orders.', 'is_active' => true]);


        // --- Create Items (Extended list based on user input) ---
        // Setting 'image' to null as requested
        Item::create(['name' => 'Dress', 'description' => 'Dress item.', 'is_active' => true]);
        Item::create(['name' => 'Hoody Jacket', 'description' => 'Hooded jacket.', 'is_active' => true]);
        Item::create(['name' => 'Jog Pant/ Pajama', 'description' => 'Jogging pant or pajama item.', 'is_active' => true]);
        Item::create(['name' => 'Legging', 'description' => 'Legging item.', 'is_active' => true]);
        Item::create(['name' => 'Long pant', 'description' => 'Basic pants item.', 'is_active' => true]);
        Item::create(['name' => 'Others', 'description' => 'Other item type.', 'is_active' => true]);
        Item::create(['name' => 'Penty', 'description' => 'Penty item.', 'is_active' => true]);
        Item::create(['name' => 'Polo', 'description' => 'Polo shirt item.', 'is_active' => true]);
        Item::create(['name' => 'Rompper', 'description' => 'Romper item.', 'is_active' => true]);
        Item::create(['name' => 'Scarf', 'description' => 'Scarf item.', 'is_active' => true]);
        Item::create(['name' => 'Serifino', 'description' => 'Serifino style item.', 'is_active' => true]);
        Item::create(['name' => 'Serifino T-Shirt', 'description' => 'Serifino style T-shirt.', 'is_active' => true]);
        Item::create(['name' => 'Shorts Pant', 'description' => 'Shorts pant item.', 'is_active' => true]);
        Item::create(['name' => 'Skirt', 'description' => 'Skirt item.', 'is_active' => true]);
        Item::create(['name' => 'Sweat Hoody', 'description' => 'Hooded sweatshirt.', 'is_active' => true]);
        Item::create(['name' => 'Sweat Shirt', 'description' => 'Sweat shirt item.', 'is_active' => true]);
        Item::create(['name' => 'Sweat Top', 'description' => 'Sweatshirt top item.', 'is_active' => true]);
        Item::create(['name' => 'Sweat Troyar', 'description' => 'Sweatshirt troyar.', 'is_active' => true]);
        Item::create(['name' => 'Sweat full Zipper', 'description' => 'Zippered sweatshirt.', 'is_active' => true]);
        Item::create(['name' => 'T-Shirt', 'description' => 'Basic T-shirt item.', 'is_active' => true]);
        Item::create(['name' => 'Tank Top', 'description' => 'Sleeveless tank top item.', 'is_active' => true]);
        Item::create(['name' => 'Top Bottom', 'description' => 'Top and bottom set.', 'is_active' => true]);
        Item::create(['name' => 'Woven Pant', 'description' => 'Woven fabric pant.', 'is_active' => true]);
        Item::create(['name' => 'Woven Shirt', 'description' => 'Woven fabric shirt.', 'is_active' => true]);
        Item::create(['name' => 'Woven Shorts Pant', 'description' => 'Woven fabric shorts pant.', 'is_active' => true]);


        // --- Create Seasons (Extended list based on user input) ---
        // Context: Late November 2025

        // Historical Internal Collections
        Season::create(['name' => 'MFO-[508]', 'description' => 'Internal MFO Collection 508 (Historical)', 'start_date' => '2024-01-01', 'end_date' => '2024-06-30', 'is_active' => true]);
        Season::create(['name' => 'MFO-[509]', 'description' => 'Internal MFO Collection 509 (Historical)', 'start_date' => '2024-07-01', 'end_date' => '2024-12-31', 'is_active' => true]);
        Season::create(['name' => 'MFO-[510]', 'description' => 'Internal MFO Collection 510 (Historical)', 'start_date' => '2025-01-01', 'end_date' => '2025-06-30', 'is_active' => true]);
        Season::create(['name' => '508', 'description' => 'Internal Collection 508', 'start_date' => '2024-01-01', 'end_date' => '2024-06-30', 'is_active' => true]);
        Season::create(['name' => '509', 'description' => 'Internal Collection 509', 'start_date' => '2024-07-01', 'end_date' => '2024-12-31', 'is_active' => true]);
        Season::create(['name' => '510', 'description' => 'Internal Collection 510', 'start_date' => '2025-01-01', 'end_date' => '2025-06-30', 'is_active' => true]);
        Season::create(['name' => '511', 'description' => 'Internal MFO Collection 511 (Past)', 'start_date' => '2025-07-01', 'end_date' => '2025-09-30', 'is_active' => true]); // Ended Sep 30

        // Historical/Past Seasons
        Season::create(['name' => 'Spring 2025', 'description' => 'Seasonal Collection', 'start_date' => '2025-03-01', 'end_date' => '2025-05-31', 'is_active' => true]);
        Season::create(['name' => 'Summer 2025', 'description' => 'Seasonal Collection', 'start_date' => '2025-06-01', 'end_date' => '2025-08-31', 'is_active' => true]);
        Season::create(['name' => 'SS-25', 'description' => 'Spring/Summer 2025 Collection', 'start_date' => '2025-03-01', 'end_date' => '2025-08-31', 'is_active' => true]);

        // Current/Active Seasons (Late November 2025)
        Season::create(['name' => 'Autumn 2025', 'description' => 'Seasonal Collection', 'start_date' => '2025-09-01', 'end_date' => '2025-11-30', 'is_active' => true]); // Active till Nov 30
        Season::create(['name' => 'Winter 2025', 'description' => 'Seasonal Collection', 'start_date' => '2025-12-01', 'end_date' => '2026-02-28', 'is_active' => true]); // Upcoming/Active
        Season::create(['name' => 'Autumn-Winter 2025', 'description' => 'Combined Seasonal Collection', 'start_date' => '2025-09-01', 'end_date' => '2026-02-28', 'is_active' => true]);
        Season::create(['name' => 'AW-25', 'description' => 'Autumn/Winter 2025 Collection', 'start_date' => '2025-09-01', 'end_date' => '2026-02-28', 'is_active' => true]);
        Season::create(['name' => '512', 'description' => 'Internal MFO Collection 512 (Current)', 'start_date' => '2025-10-01', 'end_date' => '2025-12-31', 'is_active' => true]); // Active

        // Future/Upcoming Seasons
        Season::create(['name' => 'Spring 26', 'description' => 'Seasonal Collection', 'start_date' => '2026-03-01', 'end_date' => '2026-05-31', 'is_active' => true]);
        Season::create(['name' => 'Summer 26', 'description' => 'Seasonal Collection', 'start_date' => '2026-06-01', 'end_date' => '2026-08-31', 'is_active' => true]);
        Season::create(['name' => 'SS-26', 'description' => 'Spring/Summer 2026 Collection', 'start_date' => '2026-03-01', 'end_date' => '2026-08-31', 'is_active' => true]);
        Season::create(['name' => '513', 'description' => 'Internal MFO Collection 513', 'start_date' => '2026-01-01', 'end_date' => '2026-03-31', 'is_active' => true]);
        Season::create(['name' => 'MFO-[602]', 'description' => 'Internal MFO Collection 602', 'start_date' => '2026-04-01', 'end_date' => '2026-06-30', 'is_active' => true]);
        Season::create(['name' => '602', 'description' => 'Internal Collection 602', 'start_date' => '2026-04-01', 'end_date' => '2026-06-30', 'is_active' => true]);
        Season::create(['name' => 'Autumn 26', 'description' => 'Seasonal Collection', 'start_date' => '2026-09-01', 'end_date' => '2026-11-30', 'is_active' => true]);
        Season::create(['name' => 'Winter 26', 'description' => 'Seasonal Collection', 'start_date' => '2026-12-01', 'end_date' => '2027-02-28', 'is_active' => true]);
        Season::create(['name' => 'AW-26', 'description' => 'Autumn/Winter 2026 Collection', 'start_date' => '2026-09-01', 'end_date' => '2027-02-28', 'is_active' => true]);
        Season::create(['name' => 'FW 26', 'description' => 'Fall/Winter 2026 Collection', 'start_date' => '2026-09-01', 'end_date' => '2027-02-28', 'is_active' => true]);
    }
}