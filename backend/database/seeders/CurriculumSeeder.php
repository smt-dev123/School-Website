<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('curricula')->truncate();
        DB::table('curricula')->insert([
            ['name' => 'Grade 7 Curriculum', 'description' => 'Standard curriculum for grade 7', 'core_subject_id' => 1, 'additional_subject_id' => 1, 'grade_level_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Grade 8 Curriculum', 'description' => 'Standard curriculum for grade 8', 'core_subject_id' => 1, 'additional_subject_id' => 1, 'grade_level_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Grade 9 Curriculum', 'description' => 'Standard curriculum for grade 9', 'core_subject_id' => 1, 'additional_subject_id' => 1, 'grade_level_id' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
