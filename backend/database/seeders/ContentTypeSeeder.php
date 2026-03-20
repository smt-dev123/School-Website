<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('content_types')->truncate();

        DB::table('content_types')->insert([
            ['name' => 'Video Lecture', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'PDF Document', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Interactive Exercise', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Reading Material', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Presentation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
