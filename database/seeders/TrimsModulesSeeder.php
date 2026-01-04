<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trims\TrimStatus;

class TrimsModulesSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            [
                'name' => 'Trims Detail Pending from Buyer',
                'description' => 'Complete trim details are pending from buyer and cannot proceed further',
                'is_active' => true
            ],
            [
                'name' => 'PENDING Trims Booking',
                'description' => 'Trim details approved but booking has not yet been completed',
                'is_active' => true
            ],
            [
                'name' => 'Trims Booking DONE',
                'description' => 'All required trims have been successfully booked with suppliers',
                'is_active' => true
            ],
            [
                'name' => 'Sewing Trims Inhouse',
                'description' => 'Sewing-related trims have arrived at factory and are ready for sewing',
                'is_active' => true
            ],
            [
                'name' => 'ALL Trims Inhouse',
                'description' => 'All trims required for production are received and available in-house',
                'is_active' => true
            ],
            [
                'name' => 'Other Alert!!',
                'description' => 'Special or unexpected trim-related issue requiring immediate attention',
                'is_active' => true
            ],
        ];


        foreach ($statuses as $status) {
            TrimStatus::create($status);
        }
    }
}
