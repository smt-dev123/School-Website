<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SlideSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('slides')->truncate();
        DB::table('slides')->insert([
            ['image_id' => 1, 'title' => 'Welcome to Our Platform', 'description' => 'Join our learning community', 'index' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['image_id' => 2, 'title' => 'Quality Education', 'description' => 'Excellence in teaching and learning', 'index' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
