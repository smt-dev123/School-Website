<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OfficeHourSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('office_hours')->truncate();
        DB::table('office_hours')->insert([
            ['day_of_week' => 'Monday', 'start_time' => '08:00:00', 'end_time' => '17:00:00', 'is_closed' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['day_of_week' => 'Tuesday', 'start_time' => '08:00:00', 'end_time' => '17:00:00', 'is_closed' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['day_of_week' => 'Wednesday', 'start_time' => '08:00:00', 'end_time' => '17:00:00', 'is_closed' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['day_of_week' => 'Thursday', 'start_time' => '08:00:00', 'end_time' => '17:00:00', 'is_closed' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['day_of_week' => 'Friday', 'start_time' => '08:00:00', 'end_time' => '17:00:00', 'is_closed' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['day_of_week' => 'Saturday', 'start_time' => '09:00:00', 'end_time' => '13:00:00', 'is_closed' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['day_of_week' => 'Sunday', 'start_time' => '00:00:00', 'end_time' => '00:00:00', 'is_closed' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
