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

        $buyer4 = Buyer::create([
            'name' => 'C&A',
            'address' => 'Düsseldorf, Germany',
            'phone' => '+49 211 5378 0',
            'email' => 'contact@c-and-a.com',
            'is_active' => true,
        ]);

        // Additional Buyers
        $buyer5 = Buyer::create([
            'name' => 'Adler',
            'address' => 'Vienna, Austria',
            'phone' => '+43 1 234 5678',
            'email' => 'contact@adler.at',
            'is_active' => true,
        ]);

        $buyer6 = Buyer::create([
            'name' => 'Fashion UK',
            'address' => 'London, United Kingdom',
            'phone' => '+44 20 7123 4567',
            'email' => 'info@fashionuk.com',
            'is_active' => true,
        ]);

        $buyer7 = Buyer::create([
            'name' => 'S.Oliver',
            'address' => 'Rottendorf, Germany',
            'phone' => '+49 931 2030',
            'email' => 'contact@soliver.com',
            'is_active' => true,
        ]);

        $buyer8 = Buyer::create([
            'name' => 'Next',
            'address' => 'Leicester, United Kingdom',
            'phone' => '+44 116 284 4000',
            'email' => 'contact@next.co.uk',
            'is_active' => true,
        ]);

        $buyer9 = Buyer::create([
            'name' => 'GMS',
            'address' => 'New York, USA',
            'phone' => '+1 212 555 0123',
            'email' => 'info@gms.com',
            'is_active' => true,
        ]);

        $buyer10 = Buyer::create([
            'name' => 'MW',
            'address' => 'Milan, Italy',
            'phone' => '+39 02 1234 5678',
            'email' => 'contact@mw.it',
            'is_active' => true,
        ]);

        $buyer11 = Buyer::create([
            'name' => 'Canada Sp',
            'address' => 'Toronto, Canada',
            'phone' => '+1 416 555 0123',
            'email' => 'info@canadasp.ca',
            'is_active' => true,
        ]);

        $buyer12 = Buyer::create([
            'name' => 'JW UK',
            'address' => 'Manchester, United Kingdom',
            'phone' => '+44 161 123 4567',
            'email' => 'contact@jwuk.co.uk',
            'is_active' => true,
        ]);

        $buyer13 = Buyer::create([
            'name' => 'ZXY',
            'address' => 'Shanghai, China',
            'phone' => '+86 21 1234 5678',
            'email' => 'info@zxy.cn',
            'is_active' => true,
        ]);

        $buyer14 = Buyer::create([
            'name' => 'Mad Engine',
            'address' => 'Los Angeles, USA',
            'phone' => '+1 323 555 0123',
            'email' => 'contact@madengine.com',
            'is_active' => true,
        ]);

        $buyer15 = Buyer::create([
            'name' => 'Jansen',
            'address' => 'Amsterdam, Netherlands',
            'phone' => '+31 20 123 4567',
            'email' => 'info@jansen.nl',
            'is_active' => true,
        ]);

        $buyer16 = Buyer::create([
            'name' => 'Carrefour',
            'address' => 'Paris, France',
            'phone' => '+33 1 41 04 26 00',
            'email' => 'contact@carrefour.fr',
            'is_active' => true,
        ]);

        $buyer17 = Buyer::create([
            'name' => 'JW MY',
            'address' => 'Kuala Lumpur, Malaysia',
            'phone' => '+60 3 1234 5678',
            'email' => 'contact@jwmy.com.my',
            'is_active' => true,
        ]);

        $buyer18 = Buyer::create([
            'name' => 'Nakata',
            'address' => 'Tokyo, Japan',
            'phone' => '+81 3 1234 5678',
            'email' => 'info@nakata.co.jp',
            'is_active' => true,
        ]);

        $buyer19 = Buyer::create([
            'name' => 'Malu',
            'address' => 'Barcelona, Spain',
            'phone' => '+34 93 123 4567',
            'email' => 'contact@malu.es',
            'is_active' => true,
        ]);

        $buyer20 = Buyer::create([
            'name' => 'TudorKnight',
            'address' => 'Birmingham, United Kingdom',
            'phone' => '+44 121 123 4567',
            'email' => 'info@tudorknight.co.uk',
            'is_active' => true,
        ]);

        $buyer21 = Buyer::create([
            'name' => 'BSL',
            'address' => 'Brussels, Belgium',
            'phone' => '+32 2 123 4567',
            'email' => 'contact@bsl.be',
            'is_active' => true,
        ]);

        $buyer22 = Buyer::create([
            'name' => 'Equus',
            'address' => 'Stockholm, Sweden',
            'phone' => '+46 8 123 4567',
            'email' => 'info@equus.se',
            'is_active' => true,
        ]);

        $buyer23 = Buyer::create([
            'name' => 'Erve',
            'address' => 'Copenhagen, Denmark',
            'phone' => '+45 12 34 56 78',
            'email' => 'contact@erve.dk',
            'is_active' => true,
        ]);

        $buyer24 = Buyer::create([
            'name' => 'Bioworld',
            'address' => 'Miami, USA',
            'phone' => '+1 305 555 0123',
            'email' => 'info@bioworld.com',
            'is_active' => true,
        ]);

        $buyer25 = Buyer::create([
            'name' => 'JEANS',
            'address' => 'Lisbon, Portugal',
            'phone' => '+351 21 123 4567',
            'email' => 'contact@jeans.pt',
            'is_active' => true,
        ]);

        $buyer26 = Buyer::create([
            'name' => 'Clover Collections',
            'address' => 'Dublin, Ireland',
            'phone' => '+353 1 123 4567',
            'email' => 'info@clovercollections.ie',
            'is_active' => true,
        ]);

        $buyer27 = Buyer::create([
            'name' => 'Takisada-Nagoya',
            'address' => 'Nagoya, Japan',
            'phone' => '+81 52 123 4567',
            'email' => 'contact@takisada-nagoya.co.jp',
            'is_active' => true,
        ]);

        $buyer28 = Buyer::create([
            'name' => 'GenXt',
            'address' => 'Sydney, Australia',
            'phone' => '+61 2 1234 5678',
            'email' => 'info@genxt.com.au',
            'is_active' => true,
        ]);

        $buyer29 = Buyer::create([
            'name' => 'Kleider Sourcing Ltd.',
            'address' => 'Zurich, Switzerland',
            'phone' => '+41 44 123 4567',
            'email' => 'contact@kleidersourcing.ch',
            'is_active' => true,
        ]);

        $buyer30 = Buyer::create([
            'name' => 'PPIT',
            'address' => 'Warsaw, Poland',
            'phone' => '+48 22 123 4567',
            'email' => 'info@ppit.pl',
            'is_active' => true,
        ]);

        $buyer31 = Buyer::create([
            'name' => 'Natural Design Inc',
            'address' => 'Portland, USA',
            'phone' => '+1 503 555 0123',
            'email' => 'contact@naturaldesign.com',
            'is_active' => true,
        ]);

        // Create C&A Brands (Updated)
        $brand6 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Kids Brand',
            'description' => 'C&A Kids collection',
            'is_active' => true,
        ]);

        $brand7 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Toddler Brand',
            'description' => 'C&A Toddler collection',
            'is_active' => true,
        ]);

        $brand8 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Difuzed Brand',
            'description' => 'C&A Difuzed collection',
            'is_active' => true,
        ]);

        $brand9 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Girls Kids Brand',
            'description' => 'C&A Girls Kids collection',
            'is_active' => true,
        ]);

        $brand10 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Tex Ass Brand',
            'description' => 'C&A Tex Ass collection',
            'is_active' => true,
        ]);

        $brand11 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A LBAHO Brand',
            'description' => 'C&A LBAHO collection',
            'is_active' => true,
        ]);

        $brand12 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Kids ERVE Brand',
            'description' => 'C&A Kids ERVE collection',
            'is_active' => true,
        ]);

        $brand13 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Girls Toddler Brand',
            'description' => 'C&A Girls Toddler collection',
            'is_active' => true,
        ]);

        $brand14 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A MTOPS Brand',
            'description' => 'C&A MTOPS collection',
            'is_active' => true,
        ]);

        $brand15 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A MVARI Brand',
            'description' => 'C&A MVARI collection',
            'is_active' => true,
        ]);

        $brand16 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Bio World Kids Brand',
            'description' => 'C&A Bio World Kids collection',
            'is_active' => true,
        ]);

        $brand17 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A MCOLL Brand',
            'description' => 'C&A MCOLL collection',
            'is_active' => true,
        ]);

        $brand18 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A LBAHO Disney Brand',
            'description' => 'C&A LBAHO Disney collection',
            'is_active' => true,
        ]);

        $brand19 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Kids Fashion UK Brand',
            'description' => 'C&A Kids Fashion UK collection',
            'is_active' => true,
        ]);

        $brand20 = Brand::create([
            'buyer_id' => $buyer4->id,
            'name' => 'C&A Girls Toddler Disney Brand',
            'description' => 'C&A Girls Toddler Disney collection',
            'is_active' => true,
        ]);

        // Create Depts for C&A (New Department Structure)
        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand6->id,
            'name' => 'JBKID',
            'description' => 'C&A JBKID Department',
            'merchandiser' => 'Maria Schmidt',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand7->id,
            'name' => 'JBTOD',
            'description' => 'C&A JBTOD Department',
            'merchandiser' => 'Anna Mueller',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand8->id,
            'name' => 'DIFUZED LBAHO',
            'description' => 'C&A DIFUZED LBAHO Department',
            'merchandiser' => 'Thomas Weber',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand9->id,
            'name' => 'JGKID',
            'description' => 'C&A JGKID Department',
            'merchandiser' => 'Sophie Klein',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand10->id,
            'name' => 'Tex Ass LBAHO',
            'description' => 'C&A Tex Ass LBAHO Department',
            'merchandiser' => 'Hans Müller',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand11->id,
            'name' => 'LBAHO',
            'description' => 'C&A LBAHO Department',
            'merchandiser' => 'Emma Fischer',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand12->id,
            'name' => 'JBKID ERVE',
            'description' => 'C&A JBKID ERVE Department',
            'merchandiser' => 'Lucas Wagner',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand13->id,
            'name' => 'JGTOD',
            'description' => 'C&A JGTOD Department',
            'merchandiser' => 'Lena Hoffmann',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand14->id,
            'name' => 'MTOPS',
            'description' => 'C&A MTOPS Department',
            'merchandiser' => 'Felix Bauer',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand15->id,
            'name' => 'MVARI',
            'description' => 'C&A MVARI Department',
            'merchandiser' => 'Nina Schulz',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand16->id,
            'name' => 'BIO WORLD JBKID',
            'description' => 'C&A BIO WORLD JBKID Department',
            'merchandiser' => 'Paul Richter',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand17->id,
            'name' => 'MCOLL',
            'description' => 'C&A MCOLL Department',
            'merchandiser' => 'Julia König',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand18->id,
            'name' => 'LBAHO Disney',
            'description' => 'C&A LBAHO Disney Department',
            'merchandiser' => 'Max Huber',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand19->id,
            'name' => 'JBKID FASHION UK',
            'description' => 'C&A JBKID FASHION UK Department',
            'merchandiser' => 'Sarah Clark',
            'is_active' => true,
        ]);

        Dept::create([
            'buyer_id' => $buyer4->id,
            'brand_id' => $brand20->id,
            'name' => 'JGTOD Disney',
            'description' => 'C&A JGTOD Disney Department',
            'merchandiser' => 'Oliver Brown',
            'is_active' => true,
        ]);

        // Create Classes
        ClassModel::create(['name' => '444', 'description' => 'Class 444', 'is_active' => true]);
        ClassModel::create(['name' => '446', 'description' => 'Class 446', 'is_active' => true]);
        ClassModel::create(['name' => '344', 'description' => 'Class 344', 'is_active' => true]);
        ClassModel::create(['name' => '124', 'description' => 'Class 124', 'is_active' => true]);
        ClassModel::create(['name' => '032', 'description' => 'Class 032', 'is_active' => true]);
        ClassModel::create(['name' => '030', 'description' => 'Class 030', 'is_active' => true]);
        ClassModel::create(['name' => '346', 'description' => 'Class 346', 'is_active' => true]);
        ClassModel::create(['name' => '913', 'description' => 'Class 913', 'is_active' => true]);
        ClassModel::create(['name' => '434', 'description' => 'Class 434', 'is_active' => true]);
        ClassModel::create(['name' => '963', 'description' => 'Class 963', 'is_active' => true]);
        ClassModel::create(['name' => '336', 'description' => 'Class 336', 'is_active' => true]);
        ClassModel::create(['name' => '385', 'description' => 'Class 385', 'is_active' => true]);
        ClassModel::create(['name' => '384', 'description' => 'Class 384', 'is_active' => true]);
        ClassModel::create(['name' => '608', 'description' => 'Class 608', 'is_active' => true]);
        ClassModel::create(['name' => '888', 'description' => 'Class 888', 'is_active' => true]);
        ClassModel::create(['name' => '617', 'description' => 'Class 617', 'is_active' => true]);
        ClassModel::create(['name' => '619', 'description' => 'Class 619', 'is_active' => true]);
        ClassModel::create(['name' => '614', 'description' => 'Class 614', 'is_active' => true]);
        ClassModel::create(['name' => '30',  'description' => 'Class 30',  'is_active' => true]);
        ClassModel::create(['name' => '343', 'description' => 'Class 343', 'is_active' => true]);
        ClassModel::create(['name' => '332', 'description' => 'Class 332', 'is_active' => true]);
        ClassModel::create(['name' => '355', 'description' => 'Class 355', 'is_active' => true]);
        ClassModel::create(['name' => '358', 'description' => 'Class 358', 'is_active' => true]);
        ClassModel::create(['name' => '436', 'description' => 'Class 436', 'is_active' => true]);
        ClassModel::create(['name' => '356', 'description' => 'Class 356', 'is_active' => true]);

    }
}
