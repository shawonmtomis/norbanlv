<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shipments\ShipmentMode;
use App\Models\Shipments\ShipoutCondition;
use App\Models\Shipments\ShipmentStatus;
use App\Models\Shipments\PaymentRcvcStatus;

class ShipmentsModulesSeeder extends Seeder
{
        public function run(): void
        {
            // Create Shipment Modes
            ShipmentMode::create([
        'name' => 'FOB SEA',
        'description' => 'Free On Board – Sea freight shipment where buyer bears cost after loading',
        'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'FOB AIR',
            'description' => 'Free On Board – Air freight shipment for faster delivery',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'CIF AIR',
            'description' => 'Cost, Insurance & Freight – Air shipment including insurance and freight cost',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'CPT SEA',
            'description' => 'Carriage Paid To – Sea freight where seller pays freight up to destination',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'FOB SEA-AIR',
            'description' => 'FOB shipment using combined sea and air transportation',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'CIF SEA-AIR',
            'description' => 'CIF shipment with combined sea and air transportation',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'FOB ECO AIR',
            'description' => 'FOB economical air shipment with lower cost and longer transit time',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'CIF ECO AIR',
            'description' => 'CIF economical air shipment including insurance with cost efficiency',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'UNKNOWN',
            'description' => 'Shipment mode not specified or yet to be confirmed',
            'is_active' => true,
        ]);


        // Create Shipout Conditions (Shipment Performance Status)

        ShipoutCondition::create([
            'name' => 'On Time',
            'description' => 'Shipment dispatched within the agreed shipment window',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'On Time: RFI Delay',
            'description' => 'Shipment on time but delayed internally due to RFI (Ready For Inspection) issues',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'Delay - Accepted',
            'description' => 'Shipment delayed but formally accepted by buyer without penalty',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'Delay - Air Prepaid',
            'description' => 'Shipment delayed and compensated by air shipment prepaid by seller',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'Delay - Sea/Air Prepaid',
            'description' => 'Shipment delayed and compensated using sea-air mode prepaid by seller',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'Delay - Discount',
            'description' => 'Shipment delayed and settled with buyer through price discount',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'Delay - Cancelled',
            'description' => 'Shipment delayed and order cancelled by buyer',
            'is_active' => true,
        ]);


        // Create Shipment Statuses
        ShipmentStatus::create([
            'name' => 'Shipment Pending',
            'description' => 'Shipment is awaiting processing',
            'is_active' => true,
        ]);

        ShipmentStatus::create([
            'name' => 'Ship Out',
            'description' => 'Shipment is currently being transported',
            'is_active' => true,
        ]);

        // Create Payment Receive Statuses

        PaymentRcvcStatus::create([
            'name' => 'Payment Pending',
            'description' => 'Payment has not yet been received from buyer',
            'is_active' => true,
        ]);

        PaymentRcvcStatus::create([
            'name' => 'Payment Partial Rcv',
            'description' => 'Partial payment has been received from buyer',
            'is_active' => true,
        ]);

        PaymentRcvcStatus::create([
            'name' => 'Payment Received',
            'description' => 'Full payment has been received and settled',
            'is_active' => true,
        ]);
    }
}
