<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VehicleManagement\Vehicle;
use App\Models\VehicleManagement\Driver;
use App\Models\VehicleManagement\VehicleCustomer;
use App\Models\VehicleManagement\RateCard;

class VehicleManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample vehicles
        $vehicles = [
            [
                'registration_no' => 'DHK-GA-12-3456',
                'brand' => 'Toyota',
                'model' => 'Corolla',
                'manufacturing_year' => 2020,
                'fuel_type' => 'petrol',
                'vehicle_type' => 'car',
                'current_meter_reading' => 25000,
                'registration_date' => '2020-01-15',
                'insurance_expiry' => now()->addMonths(6),
                'tax_token_expiry' => now()->addMonths(3),
            ],
            [
                'registration_no' => 'DHK-TA-15-7890',
                'brand' => 'Mahindra',
                'model' => 'Pickup',
                'manufacturing_year' => 2019,
                'fuel_type' => 'diesel',
                'vehicle_type' => 'truck',
                'current_meter_reading' => 45000,
                'registration_date' => '2019-03-20',
                'insurance_expiry' => now()->addMonths(4),
                'tax_token_expiry' => now()->addMonths(2),
            ],
            [
                'registration_no' => 'DHK-KHA-18-1234',
                'brand' => 'Honda',
                'model' => 'City',
                'manufacturing_year' => 2021,
                'fuel_type' => 'petrol',
                'vehicle_type' => 'car',
                'current_meter_reading' => 15000,
                'registration_date' => '2021-06-10',
                'insurance_expiry' => now()->addMonths(8),
                'tax_token_expiry' => now()->addMonths(5),
            ]
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }

        // Create sample drivers
        $drivers = [
            [
                'name' => 'আবুল হাসান',
                'phone' => '01712345678',
                'email' => 'abul@example.com',
                'license_no' => 'DRV001234',
                'license_expiry' => now()->addYear(),
                'license_type' => 'professional',
                'address' => 'মিরপুর, ঢাকা',
                'joining_date' => '2022-01-01',
                'basic_salary' => 25000,
            ],
            [
                'name' => 'করিম উদ্দিন',
                'phone' => '01798765432',
                'email' => 'karim@example.com',
                'license_no' => 'DRV005678',
                'license_expiry' => now()->addMonths(8),
                'license_type' => 'heavy',
                'address' => 'ধানমন্ডি, ঢাকা',
                'joining_date' => '2021-05-15',
                'basic_salary' => 28000,
            ],
            [
                'name' => 'রহিম মিয়া',
                'phone' => '01923456789',
                'license_no' => 'DRV009012',
                'license_expiry' => now()->addMonths(6),
                'license_type' => 'light',
                'address' => 'উত্তরা, ঢাকা',
                'joining_date' => '2023-03-01',
                'basic_salary' => 22000,
            ]
        ];

        foreach ($drivers as $driver) {
            Driver::create($driver);
        }

        // Create sample customers
        $customers = [
            [
                'name' => 'Norban Group Head Office',
                'code' => 'NGH001',
                'type' => 'internal',
                'contact_person' => 'Admin Department',
                'phone' => '02-9876543',
                'email' => 'admin@norbangroup.com',
                'address' => 'গুলশান, ঢাকা',
            ],
            [
                'name' => 'Export Division',
                'code' => 'EXP001',
                'type' => 'internal',
                'contact_person' => 'Export Manager',
                'phone' => '02-9876544',
                'address' => 'বনানী, ঢাকা',
            ],
            [
                'name' => 'ABC Buying House',
                'code' => 'ABC001',
                'type' => 'external',
                'contact_person' => 'John Smith',
                'phone' => '02-8765432',
                'email' => 'john@abc.com',
                'address' => 'বারিধারা, ঢাকা',
            ],
            [
                'name' => 'Project Alpha',
                'code' => 'PRJ001',
                'type' => 'project',
                'contact_person' => 'Project Manager',
                'phone' => '01987654321',
                'address' => 'সাভার, ঢাকা',
            ]
        ];

        foreach ($customers as $customer) {
            VehicleCustomer::create($customer);
        }

        // Create sample rate cards
        $rateCards = [
            [
                'name' => 'Standard Global Rate',
                'applies_to' => 'global',
                'applicable_id' => null,
                'effective_from' => now()->subMonths(6),
                'effective_to' => null,
                'rate_per_km' => 15.00,
                'rate_per_minute' => 2.50,
                'ot_threshold_minutes' => 600, // 10 hours
                'weekend_rule_type' => 'multiplier',
                'weekend_multiplier' => 1.5,
                'holiday_rules' => [
                    'dates' => [
                        now()->format('Y') . '-02-21', // Language Day
                        now()->format('Y') . '-03-26', // Independence Day
                        now()->format('Y') . '-12-16', // Victory Day
                    ]
                ],
            ],
            [
                'name' => 'External Customer Premium Rate',
                'applies_to' => 'customer',
                'applicable_id' => 3, // ABC Buying House
                'effective_from' => now()->subMonths(3),
                'effective_to' => null,
                'rate_per_km' => 20.00,
                'rate_per_minute' => 3.00,
                'ot_threshold_minutes' => 480, // 8 hours
                'weekend_rule_type' => 'fixed_extra',
                'weekend_fixed_extra' => 500.00,
                'holiday_rules' => [
                    'dates' => []
                ],
            ],
            [
                'name' => 'Project Special Rate',
                'applies_to' => 'project',
                'applicable_id' => 4, // Project Alpha
                'effective_from' => now()->subMonth(),
                'effective_to' => now()->addMonths(6),
                'rate_per_km' => 12.00,
                'rate_per_minute' => 2.00,
                'ot_threshold_minutes' => 720, // 12 hours
                'weekend_rule_type' => 'multiplier',
                'weekend_multiplier' => 1.2,
                'holiday_rules' => [
                    'dates' => []
                ],
            ]
        ];

        foreach ($rateCards as $rateCard) {
            RateCard::create($rateCard);
        }
    }
}