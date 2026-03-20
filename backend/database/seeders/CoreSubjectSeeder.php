<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoreSubjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('core_subjects')->truncate();
        DB::table('core_subjects')->insert([
            ['name' => 'Mathematics', 'core_list_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Physics', 'core_list_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'English', 'core_list_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'History', 'core_list_id' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
