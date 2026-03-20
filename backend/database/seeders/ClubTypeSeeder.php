<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClubTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('club_types')->truncate();
        DB::table('club_types')->insert([
            ['name' => 'ក្ក្លឹបបច្ចេកវិទ្យា និង នវានុវត្តន៍ (Technology & STEM)', 'description' => 'ក្ក្លឹបបច្ចេកវិទ្យា និង នវានុវត្តន៍ (Technology & STEM)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ក្លឹបអនុវត្តន៍បច្ចេកទេស (Technology & Innovation)', 'description' => 'ក្លឹបអនុវត្តន៍បច្ចេកទេស (Technology & Innovation)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
