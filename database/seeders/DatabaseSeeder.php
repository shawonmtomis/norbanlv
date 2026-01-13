<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed system modules first (factories, locations, departments, designations)
        $this->call([
            \Database\Seeders\SystemModulesSeeder::class,
            \Database\Seeders\StyleModulesSeeder::class,
            \Database\Seeders\PODetailsAndDelaySummarySeeder::class,
            \Database\Seeders\ShipmentsModulesSeeder::class,
            \Database\Seeders\StylingDetailsModulesSeeder::class,
            \Database\Seeders\FabricsModulesSeeder::class,
            \Database\Seeders\PriceAndPurchaseModulesSeeder::class,
            \Database\Seeders\YarnsModulesSeeder::class,
            \Database\Seeders\TrimsModulesSeeder::class,
            \Database\Seeders\BaseHangerStatusSeeder::class,
            \Database\Seeders\FirstProtoStatusSeeder::class,
            \Database\Seeders\PrintEmbrSoffStatusSeeder::class,
            \Database\Seeders\BlackSsFitStatusSeeder::class,
            \Database\Seeders\TestSampleStatusSeeder::class,
            \Database\Seeders\GssPpStatusSeeder::class,
            \Database\Seeders\FfpStatusSeeder::class,
            \Database\Seeders\ProductionFileStatusSeeder::class,
            \Database\Seeders\GarmentProductionStatusSeeder::class,
            \Database\Seeders\BulkHangerStatusSeeder::class,
            \Database\Seeders\PartSeeder::class,
            \Database\Seeders\PermissionsTableSeeder::class,
            \Database\Seeders\RolesTableSeeder::class,
            \Database\Seeders\UsersTableSeeder::class,
            
            // Asset Management Seeders
            \Database\Seeders\AssetStatusSeeder::class,
            \Database\Seeders\AssetTypeSeeder::class,
            \Database\Seeders\VendorSeeder::class,
            \Database\Seeders\AssetSeeder::class,
            \Database\Seeders\AccessoriesItemSeeder::class,
            \Database\Seeders\AccessoriesUnitSeeder::class,
            \Database\Seeders\AccessoriesNameSeeder::class,
            \Database\Seeders\SupplierSeeder::class,
            
            // Daily Work Module Seeder
            \Database\Seeders\DailyWorkModuleSeeder::class,
            
            // Import Export Statement Module Seeder (optional - requires existing data)
            // \Database\Seeders\ImportExportModulesSeeder::class,
        ]);
    }
}
