<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogTagSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('blog_tags')->truncate();
        DB::table('blog_tags')->insert([
            ['blog_id' => 1, 'tag_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['blog_id' => 1, 'tag_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['blog_id' => 1, 'tag_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['blog_id' => 1, 'tag_id' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['blog_id' => 1, 'tag_id' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
