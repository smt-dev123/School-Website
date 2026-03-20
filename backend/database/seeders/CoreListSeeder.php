<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoreListSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('core_lists')->truncate();
        DB::table('core_lists')->insert([
            ['name' => 'STEM Subjects', 'note' => 'Science, Technology, Engineering, Mathematics', 'index' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Languages', 'note' => 'Language courses', 'index' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Social Studies', 'note' => 'History and Geography', 'index' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}