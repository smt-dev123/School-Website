<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("tags")->truncate();
        DB::table("tags")->insert([
            ['name' => 'Technology', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Education', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tips & Tricks', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'News', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Updates', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
