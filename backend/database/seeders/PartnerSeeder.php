<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('partners')->truncate();
        DB::table('partners')->insert([
            ['name' => 'ក្រសួងអប់រំយុវជន និងកីឡា', 'image_id' => 6, 'url' => '#', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ថ្នាលបឋម', 'image_id' => 7, 'url' => '#', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'សាលាឌីជីថល', 'image_id' => 8, 'url' => '#', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
