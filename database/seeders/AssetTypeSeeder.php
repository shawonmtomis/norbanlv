<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AssetType;

class AssetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $assetTypes = [
            [
                'name' => 'Desktop Computer',
                'description' => 'Desktop computers including CPU, Monitor, Keyboard, Mouse',
                'useful_life_months' => 48,
                'warranty_months' => 24,
                'active' => true
            ],
            [
                'name' => 'Laptop Computer',
                'description' => 'Portable laptop computers',
                'useful_life_months' => 36,
                'warranty_months' => 24,
                'active' => true
            ],
            [
                'name' => 'Printer',
                'description' => 'Office printers including inkjet and laser printers',
                'useful_life_months' => 60,
                'warranty_months' => 12,
                'active' => true
            ],
            [
                'name' => 'Scanner',
                'description' => 'Document scanners and multifunction devices',
                'useful_life_months' => 60,
                'warranty_months' => 12,
                'active' => true
            ],
            [
                'name' => 'Projector',
                'description' => 'Digital projectors for presentations',
                'useful_life_months' => 60,
                'warranty_months' => 24,
                'active' => true
            ],
            [
                'name' => 'Network Equipment',
                'description' => 'Routers, switches, access points, and network devices',
                'useful_life_months' => 60,
                'warranty_months' => 12,
                'active' => true
            ],
            [
                'name' => 'Server',
                'description' => 'Server computers and rack-mounted equipment',
                'useful_life_months' => 60,
                'warranty_months' => 36,
                'active' => true
            ],
            [
                'name' => 'UPS',
                'description' => 'Uninterruptible Power Supply systems',
                'useful_life_months' => 48,
                'warranty_months' => 24,
                'active' => true
            ],
            [
                'name' => 'External Hard Drive',
                'description' => 'External storage devices and backup drives',
                'useful_life_months' => 36,
                'warranty_months' => 12,
                'active' => true
            ],
            [
                'name' => 'Monitor',
                'description' => 'Computer monitors and displays',
                'useful_life_months' => 60,
                'warranty_months' => 36,
                'active' => true
            ],
            [
                'name' => 'IP Phone',
                'description' => 'VoIP phones and communication devices',
                'useful_life_months' => 48,
                'warranty_months' => 12,
                'active' => true
            ],
            [
                'name' => 'Software License',
                'description' => 'Software licenses and digital assets',
                'useful_life_months' => 36,
                'warranty_months' => 12,
                'active' => true
            ]
        ];

        foreach ($assetTypes as $type) {
            AssetType::firstOrCreate(
                ['name' => $type['name']],
                $type
            );
        }
    }
}