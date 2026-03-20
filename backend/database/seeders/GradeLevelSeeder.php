<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradeLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('grade_levels')->truncate();
        DB::table('grade_levels')->insert([
            ['name' => 'ថ្នាក់ទី ៧', 'note' => '', 'index' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ថ្នាក់ទី ៨', 'note' => '', 'index' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ថ្នាក់ទី ៩', 'note' => '', 'index' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
