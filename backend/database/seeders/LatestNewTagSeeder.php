<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LatestNewTagSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('latest_new_tags')->truncate();
        DB::table('latest_new_tags')->insert([
            ['name' => 'ព័ត៌មាន', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ព្រឹត្តិការណ៍', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ការចុះឈ្មោះ', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
