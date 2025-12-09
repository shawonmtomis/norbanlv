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
            'name' => 'Air Freight',
            'description' => 'Fast air transportation for urgent shipments',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'Sea Freight',
            'description' => 'Economical ocean transportation for bulk cargo',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'Express Courier',
            'description' => 'Door-to-door express delivery service',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'Rail Freight',
            'description' => 'Ground transportation via railway',
            'is_active' => true,
        ]);

        ShipmentMode::create([
            'name' => 'Road Transport',
            'description' => 'Truck-based overland shipping',
            'is_active' => true,
        ]);

        // Create Shipout Conditions
        ShipoutCondition::create([
            'name' => 'FOB',
            'description' => 'Free On Board - Seller delivers goods on board vessel',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'CIF',
            'description' => 'Cost, Insurance and Freight - Seller pays for shipping and insurance',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'EXW',
            'description' => 'Ex Works - Buyer collects from seller premises',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'DDP',
            'description' => 'Delivered Duty Paid - Seller responsible for all costs',
            'is_active' => true,
        ]);

        ShipoutCondition::create([
            'name' => 'CFR',
            'description' => 'Cost and Freight - Seller pays freight to destination port',
            'is_active' => true,
        ]);

        // Create Shipment Statuses
        ShipmentStatus::create([
            'name' => 'Pending',
            'description' => 'Shipment is awaiting processing',
            'is_active' => true,
        ]);

        ShipmentStatus::create([
            'name' => 'In Transit',
            'description' => 'Shipment is currently being transported',
            'is_active' => true,
        ]);

        ShipmentStatus::create([
            'name' => 'Delivered',
            'description' => 'Shipment has been successfully delivered',
            'is_active' => true,
        ]);

        ShipmentStatus::create([
            'name' => 'Delayed',
            'description' => 'Shipment is experiencing delays',
            'is_active' => true,
        ]);

        ShipmentStatus::create([
            'name' => 'Cancelled',
            'description' => 'Shipment has been cancelled',
            'is_active' => false,
        ]);

        ShipmentStatus::create([
            'name' => 'Returned',
            'description' => 'Shipment has been returned to sender',
            'is_active' => true,
        ]);

        // Create Payment Rcvc Statuses
        PaymentRcvcStatus::create([
            'name' => 'Pending',
            'description' => 'Payment not yet received',
            'is_active' => true,
        ]);

        PaymentRcvcStatus::create([
            'name' => 'Partially Received',
            'description' => 'Part of the payment has been received',
            'is_active' => true,
        ]);

        PaymentRcvcStatus::create([
            'name' => 'Fully Received',
            'description' => 'Complete payment has been received',
            'is_active' => true,
        ]);

        PaymentRcvcStatus::create([
            'name' => 'Overdue',
            'description' => 'Payment is past the due date',
            'is_active' => true,
        ]);

        PaymentRcvcStatus::create([
            'name' => 'Disputed',
            'description' => 'Payment is under dispute',
            'is_active' => true,
        ]);

        PaymentRcvcStatus::create([
            'name' => 'Refunded',
            'description' => 'Payment has been refunded',
            'is_active' => false,
        ]);
    }
}
