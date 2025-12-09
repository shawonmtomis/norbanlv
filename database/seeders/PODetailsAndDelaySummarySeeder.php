<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PODetails\Color;
use App\Models\DelaySummary\ReprintShipmentMode;

class PODetailsAndDelaySummarySeeder extends Seeder
{
    public function run(): void
    {
        // Create Colors
        Color::create([
            'name' => 'Red',
            'description' => 'Vibrant red color',
            'is_active' => true,
        ]);

        Color::create([
            'name' => 'Blue',
            'description' => 'Classic blue color',
            'is_active' => true,
        ]);

        Color::create([
            'name' => 'Black',
            'description' => 'Solid black color',
            'is_active' => true,
        ]);

        Color::create([
            'name' => 'White',
            'description' => 'Pure white color',
            'is_active' => true,
        ]);

        Color::create([
            'name' => 'Navy',
            'description' => 'Deep navy blue color',
            'is_active' => true,
        ]);

        Color::create([
            'name' => 'Gray',
            'description' => 'Neutral gray color',
            'is_active' => true,
        ]);

        // Create Reprint Shipment Modes
        ReprintShipmentMode::create([
            'name' => 'Air',
            'description' => 'Air shipment for urgent deliveries',
            'is_active' => true,
        ]);

        ReprintShipmentMode::create([
            'name' => 'Sea',
            'description' => 'Sea freight for bulk shipments',
            'is_active' => true,
        ]);

        ReprintShipmentMode::create([
            'name' => 'Express',
            'description' => 'Express courier service',
            'is_active' => true,
        ]);

        ReprintShipmentMode::create([
            'name' => 'Ground',
            'description' => 'Ground transportation',
            'is_active' => true,
        ]);

        ReprintShipmentMode::create([
            'name' => 'Rail',
            'description' => 'Railway freight transportation',
            'is_active' => false,
        ]);
    }
}
