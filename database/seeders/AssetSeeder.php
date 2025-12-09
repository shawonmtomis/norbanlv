<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Assets\Asset;
use App\Models\AssetType;
use App\Models\Assets\AssetStatus;
use App\Models\Vendor;
use Carbon\Carbon;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get asset types and vendors
        $desktopType = AssetType::where('name', 'Desktop Computer')->first();
        $laptopType = AssetType::where('name', 'Laptop Computer')->first();
        $printerType = AssetType::where('name', 'Printer')->first();
        
        $dellVendor = Vendor::where('name', 'Dell Technologies Bangladesh')->first();
        $hpVendor = Vendor::where('name', 'HP Bangladesh')->first();
        $cannonVendor = Vendor::where('name', 'Canon Bangladesh')->first();
        
        $activeStatus = AssetStatus::where('label', 'In Stock')->first();
        
        $assets = [
            // Desktop Computers
            [
                'asset_tag' => 'DELL-DT-001',
                'name' => 'Dell OptiPlex 7090',
                'model' => 'OptiPlex 7090',
                'serial' => 'DT7090001',
                'asset_type_id' => $desktopType?->id,
                'vendor_id' => $dellVendor?->id,
                'asset_status_id' => $activeStatus?->id,
                'purchase_date' => Carbon::now()->subMonths(6),
                'purchase_cost' => 85000.00,
                'location_text' => 'CEO Office',
                'warranty_months' => 24,
                'warranty_end' => Carbon::now()->addMonths(18)
            ],
            [
                'asset_tag' => 'DELL-DT-002',
                'name' => 'Dell OptiPlex 5090',
                'model' => 'OptiPlex 5090',
                'serial' => 'DT5090002',
                'asset_type_id' => $desktopType?->id,
                'vendor_id' => $dellVendor?->id,
                'asset_status_id' => $activeStatus?->id,
                'purchase_date' => Carbon::now()->subMonths(6),
                'purchase_cost' => 65000.00,
                'location_text' => 'Manager Office',
                'warranty_months' => 24,
                'warranty_end' => Carbon::now()->addMonths(18)
            ],
            [
                'asset_tag' => 'HP-PR-001',
                'name' => 'HP LaserJet Pro M404n',
                'model' => 'LaserJet Pro M404n',
                'serial' => 'LJ404001',
                'asset_type_id' => $printerType?->id,
                'vendor_id' => $hpVendor?->id,
                'asset_status_id' => $activeStatus?->id,
                'purchase_date' => Carbon::now()->subMonths(5),
                'purchase_cost' => 25000.00,
                'location_text' => 'Accounts Department',
                'warranty_months' => 12,
                'warranty_end' => Carbon::now()->addMonths(7)
            ]
        ];

        foreach ($assets as $assetData) {
            Asset::create($assetData);
        }
    }
}
