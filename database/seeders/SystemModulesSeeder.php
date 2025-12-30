<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\System\Factory;
use App\Models\System\Location;
use App\Models\System\Department;
use App\Models\System\Designation;
use App\Models\Buyer;
use App\Models\Brand;
use App\Models\Dept;
use App\Models\ClassModel;

class SystemModulesSeeder extends Seeder
{
    public function run(): void
    {
        // Create Factories
        $factory1 = Factory::create([
            'name' => 'NCL',
            'code' => 'NCL',
            'description' => 'Apparel Manufacturer',
            'is_active' => true,
        ]);

        $factory2 = Factory::create([
            'name' => 'HAL',
            'code' => 'HAL',
            'description' => 'Apparel Manufacturer',
            'is_active' => true,
        ]);

        // Create Locations for Factory 1
        $location1 = Location::create([
            'factory_id' => $factory1->id,
            'name' => 'Admin Building',
            'code' => 'A001',
            'address' => 'Sarabo, Kashimpur, Gazipur',
            'phone' => '+88 09666-910012',
            'email' => 'info@norbangroup.com',
            'is_active' => true,
        ]);

        $location2 = Location::create([
            'factory_id' => $factory1->id,
            'name' => 'Dyeing Building',
            'code' => 'D001',
            'address' => 'Sarabo, Kashimpur, Gazipur',
            'phone' => '+88 09666-910012',
            'email' => 'info@norbangroup.com',
            'is_active' => true,
        ]);

        // Create Locations for Factory 2
        $location3 = Location::create([
            'factory_id' => $factory2->id,
            'name' => 'Warehouse 1',
            'code' => 'L003',
            'address' => 'Warehouse Road',
            'phone' => '01733333333',
            'email' => 'warehouse1@example.com',
            'is_active' => true,
        ]);

        // Create Departments
        $dept1 = Department::create([
            'location_id' => $location1->id,
            'name' => 'Production',
            'description' => 'Production department',
            'is_active' => true,
        ]);

        $dept2 = Department::create([
            'location_id' => $location1->id,
            'name' => 'Quality Control',
            'description' => 'QC department',
            'is_active' => true,
        ]);

        $dept3 = Department::create([
            'location_id' => $location2->id,
            'name' => 'Maintenance',
            'description' => 'Maintenance department',
            'is_active' => true,
        ]);

        // Create Designations
        Designation::create([
            'department_id' => $dept1->id,
            'name' => 'Production Manager',
            'level' => 'Manager',
            'is_active' => true,
        ]);

        Designation::create([
            'department_id' => $dept1->id,
            'name' => 'Production Supervisor',
            'level' => 'Supervisor',
            'is_active' => true,
        ]);

        Designation::create([
            'department_id' => $dept2->id,
            'name' => 'QC Inspector',
            'level' => 'Officer',
            'is_active' => true,
        ]);

        // Create Buyers
        $buyer1 = Buyer::create([
            'name' => 'H&M',
            'address' => 'Stockholm, Sweden',
            'phone' => '+46 8 796 55 00',
            'email' => 'contact@hm.com',
            'is_active' => true,
        ]);

        $buyer2 = Buyer::create([
            'name' => 'Zara',
            'address' => 'Arteixo, Spain',
            'phone' => '+34 981 18 54 00',
            'email' => 'info@zara.com',
            'is_active' => true,
        ]);

        $buyer3 = Buyer::create([
            'name' => 'GAP',
            'address' => 'San Francisco, USA',
            'phone' => '+1 800 427 7895',
            'email' => 'contact@gap.com',
            'is_active' => true,
        ]);

        // Create Brands for Buyers
        $brand1 = Brand::create([
            'buyer_id' => $buyer1->id,
            'name' => 'H&M Basic',
            'description' => 'Basic clothing line',
            'is_active' => true,
        ]);

        $brand2 = Brand::create([
            'buyer_id' => $buyer1->id,
            'name' => 'H&M Premium',
            'description' => 'Premium clothing line',
            'is_active' => true,
        ]);

        $brand3 = Brand::create([
            'buyer_id' => $buyer2->id,
            'name' => 'Zara Woman',
            'description' => 'Women\'s fashion',
            'is_active' => true,
        ]);

        $brand4 = Brand::create([
            'buyer_id' => $buyer2->id,
            'name' => 'Zara Man',
            'description' => 'Men\'s fashion',
            'is_active' => true,
        ]);

        $brand5 = Brand::create([
            'buyer_id' => $buyer3->id,
            'name' => 'GAP Kids',
            'description' => 'Children\'s clothing',
            'is_active' => true,
        ]);

        // Create Depts (Departments under Brands)
        Dept::create([
            'buyer_id' => $buyer1->id,
            'brand_id' => $brand1->id,
            'name' => 'Casual Wear',
            'description' => 'Casual clothing department',
            'merchandiser' => 'John Smith',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer1->id,
            'brand_id' => $brand1->id,
            'name' => 'Sportswear',
            'description' => 'Sports and athletic wear',
            'merchandiser' => 'Sarah Johnson',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer1->id,
            'brand_id' => $brand2->id,
            'name' => 'Formal Wear',
            'description' => 'Premium formal clothing',
            'merchandiser' => 'Michael Brown',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer2->id,
            'brand_id' => $brand3->id,
            'name' => 'Dresses',
            'description' => 'Women\'s dresses collection',
            'merchandiser' => 'Emily Davis',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer2->id,
            'brand_id' => $brand4->id,
            'name' => 'Shirts & Trousers',
            'description' => 'Men\'s shirts and trousers',
            'merchandiser' => 'David Wilson',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer3->id,
            'brand_id' => $brand5->id,
            'name' => 'Toddler Collection',
            'description' => 'Clothing for toddlers',
            'merchandiser' => 'Lisa Anderson',
            'is_active' => true,
        ]);

        // Create Classes
        ClassModel::create([
            'name' => 'Premium',
            'description' => 'High-end premium products',
            'is_active' => true,
        ]);

        ClassModel::create([
            'name' => 'Standard',
            'description' => 'Standard quality products',
            'is_active' => true,
        ]);

        ClassModel::create([
            'name' => 'Economy',
            'description' => 'Budget-friendly products',
            'is_active' => true,
        ]);

        ClassModel::create([
            'name' => 'Luxury',
            'description' => 'Luxury and exclusive items',
            'is_active' => true,
        ]);
    }
}
