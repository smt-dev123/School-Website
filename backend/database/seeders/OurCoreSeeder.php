<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OurCoreSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('our_cores')->truncate();
        DB::table('our_cores')->insert([
            ['name' => 'Excellence', 'description' => 'Commitment to highest standards', 'icon' => 'star', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Integrity', 'description' => 'Honesty and transparency', 'icon' => 'shield', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Innovation', 'description' => 'Embracing new ideas', 'icon' => 'lightbulb', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}