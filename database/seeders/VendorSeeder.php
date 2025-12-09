<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            [
                'name' => 'Dell Technologies Bangladesh',
                'contact' => 'Rashid Ahmed',
                'phone' => '+880-2-58810264',
                'email' => 'rashid.ahmed@dell.com',
                'address' => 'House 17, Road 8, Dhanmondi, Dhaka-1205',
                'notes' => 'Official Dell distributor for computers and servers'
            ],
            [
                'name' => 'HP Bangladesh',
                'contact' => 'Farhan Rahman',
                'phone' => '+880-2-9612345',
                'email' => 'farhan.rahman@hp.com',
                'address' => 'Level 8, Confidence Centre, Tejgaon, Dhaka-1208',
                'notes' => 'HP computers, printers and enterprise solutions'
            ],
            [
                'name' => 'Lenovo Bangladesh',
                'contact' => 'Tahsin Mahmud',
                'phone' => '+880-2-48950123',
                'email' => 'tahsin.mahmud@lenovo.com',
                'address' => 'Plot 11, Road 13/A, Dhanmondi, Dhaka-1209',
                'notes' => 'Lenovo laptops and ThinkPad series'
            ],
            [
                'name' => 'Computer Source Ltd.',
                'contact' => 'Karim Uddin',
                'phone' => '+880-1711-123456',
                'email' => 'karim@computersource.com.bd',
                'address' => 'Multiplan Centre, New Elephant Road, Dhaka-1205',
                'notes' => 'Local IT equipment supplier and system integrator'
            ],
            [
                'name' => 'Star Tech & Engineering Ltd.',
                'contact' => 'Nasir Hossain',
                'phone' => '+880-9639-000888',
                'email' => 'nasir@startech.com.bd',
                'address' => '28 Kazi Nazrul Islam Ave, Kawran Bazar, Dhaka-1215',
                'notes' => 'Computer hardware, peripherals and networking equipment'
            ],
            [
                'name' => 'Canon Bangladesh',
                'contact' => 'Shahidul Islam',
                'phone' => '+880-2-9880320',
                'email' => 'shahidul@canon.com.bd',
                'address' => 'House 5A, Road 16, Dhanmondi, Dhaka-1209',
                'notes' => 'Canon printers, scanners and photocopiers'
            ],
            [
                'name' => 'Brother International Bangladesh',
                'contact' => 'Mohammad Ali',
                'phone' => '+880-2-9661234',
                'email' => 'mohammad.ali@brother.com.bd',
                'address' => 'Plot 23, Road 90, Gulshan-2, Dhaka-1212',
                'notes' => 'Brother printers and office equipment'
            ],
            [
                'name' => 'Cisco Systems Bangladesh',
                'contact' => 'Ruhul Amin',
                'phone' => '+880-2-58952341',
                'email' => 'ruhul.amin@cisco.com',
                'address' => 'Level 12, BDBL Bhaban, Motijheel C/A, Dhaka-1000',
                'notes' => 'Network equipment, routers and switches'
            ],
            [
                'name' => 'APC by Schneider Electric',
                'contact' => 'Salman Khan',
                'phone' => '+880-2-9836547',
                'email' => 'salman.khan@schneider-electric.com',
                'address' => 'Plot 56, Progoti Sarani, Baridhara DOHS, Dhaka-1229',
                'notes' => 'UPS systems and power protection solutions'
            ],
            [
                'name' => 'Microsoft Bangladesh',
                'contact' => 'Farzana Begum',
                'phone' => '+880-2-9567890',
                'email' => 'farzana@microsoft.com',
                'address' => 'Bay\'s Galleria, 57 Gulshan Avenue, Dhaka-1212',
                'notes' => 'Microsoft software licenses and cloud services'
            ],
            [
                'name' => 'Ryans Computers Ltd.',
                'contact' => 'Ahmed Hasan',
                'phone' => '+880-9610-500500',
                'email' => 'ahmed@ryanscomputers.com',
                'address' => '15 Gulshan Avenue, Gulshan-1, Dhaka-1212',
                'notes' => 'Computer retail and corporate solutions'
            ],
            [
                'name' => 'Global Technology Ltd.',
                'contact' => 'Rezaul Karim',
                'phone' => '+880-1972-123456',
                'email' => 'rezaul@globaltech.com.bd',
                'address' => 'IDB Bhaban, Agargaon, Sher-e-Bangla Nagar, Dhaka-1207',
                'notes' => 'IT solutions and system integration services'
            ]
        ];

        foreach ($vendors as $vendor) {
            Vendor::firstOrCreate(
                ['name' => $vendor['name']],
                $vendor
            );
        }
    }
}