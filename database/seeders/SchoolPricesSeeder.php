<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolPricesSeeder extends Seeder
{
    public function run(): void
    {
                DB::table('school_prices')->truncate();
                DB::table('school_prices')->insert([
            [
                'school_name' => 'UPS Driving School',
                'theoretical_car' => 2400,
                'theoretical_motorcycle' => 2000,

                'car_beginner' => 2500,
                'car_intermediate' => 3500,
                'car_advanced' => 5000,
                'car_defensive' => 3000,
                'car_per_hour' => 700,

                'motor_beginner' => 2000,
                'motor_intermediate' => 3000,
                'motor_advanced' => 4200,
                'motor_defensive' => 2500,
                'motor_per_hour' => 600,

                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'school_name' => 'PDI Driving Institute',
                'theoretical_car' => 2300,
                'theoretical_motorcycle' => 1900,

                'car_beginner' => 2300,
                'car_intermediate' => 3300,
                'car_advanced' => 4800,
                'car_defensive' => 2900,
                'car_per_hour' => 650,

                'motor_beginner' => 1900,
                'motor_intermediate' => 2700,
                'motor_advanced' => 3900,
                'motor_defensive' => 2300,
                'motor_per_hour' => 550,

                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'school_name' => 'Bakersfield Driving Academy',
                'theoretical_car' => 2500,
                'theoretical_motorcycle' => 2100,

                'car_beginner' => 2600,
                'car_intermediate' => 3600,
                'car_advanced' => 5200,
                'car_defensive' => 3100,
                'car_per_hour' => 750,

                'motor_beginner' => 2100,
                'motor_intermediate' => 3100,
                'motor_advanced' => 4400,
                'motor_defensive' => 2600,
                'motor_per_hour' => 650,

                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'school_name' => 'Blue Chip Driving School',
                'theoretical_car' => 2200,
                'theoretical_motorcycle' => 1800,

                'car_beginner' => 2400,
                'car_intermediate' => 3400,
                'car_advanced' => 5000,
                'car_defensive' => 2950,
                'car_per_hour' => 700,

                'motor_beginner' => 1900,
                'motor_intermediate' => 2800,
                'motor_advanced' => 4000,
                'motor_defensive' => 2400,
                'motor_per_hour' => 550,

                'created_at' => now(), 'updated_at' => now()
            ],
        ]);
    }
}
