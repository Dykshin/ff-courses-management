<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Field;
use App\Models\PriceRate;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Fields
        $fieldA = Field::create(['name' => 'Field A (Pro)', 'type' => '5-a-side', 'status' => 'active']);
        $fieldB = Field::create(['name' => 'Field B (Standard)', 'type' => '5-a-side', 'status' => 'active']);
        $fieldC = Field::create(['name' => 'Field C (Large)', 'type' => '7-a-side', 'status' => 'active']);
        $fieldD = Field::create(['name' => 'Field D (Premium)', 'type' => '11-a-side', 'status' => 'active']);

        // 2. Create Customers
        Customer::create(['name' => 'John Doe', 'phone' => '0901234567', 'email' => 'john@example.com']);
        Customer::create(['name' => 'Jane Smith', 'phone' => '0907654321', 'email' => 'jane@example.com']);

        // 3. Create Price Rates
        $types = ['5-a-side', '7-a-side', '11-a-side'];
        $baseRates = [
            '5-a-side' => 300000,
            '7-a-side' => 500000,
            '11-a-side' => 1000000
        ];

        foreach ($types as $type) {
            // Weekday Morning (06:00 - 16:00)
            PriceRate::create([
                'field_type' => $type,
                'day_type' => 'weekday',
                'start_time' => '06:00:00',
                'end_time' => '16:00:00',
                'hourly_rate' => $baseRates[$type]
            ]);

            // Weekday Evening (16:00 - 23:00)
            PriceRate::create([
                'field_type' => $type,
                'day_type' => 'weekday',
                'start_time' => '16:00:00',
                'end_time' => '23:59:59',
                'hourly_rate' => $baseRates[$type] * 1.5 // 50% surge
            ]);

            // Weekend All Day
            PriceRate::create([
                'field_type' => $type,
                'day_type' => 'weekend',
                'start_time' => '00:00:00',
                'end_time' => '23:59:59',
                'hourly_rate' => $baseRates[$type] * 2 // 100% surge
            ]);
        }
    }
}
