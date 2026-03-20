<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeacherEducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data to avoid duplicates
        DB::table('teacher_education')->truncate();

        $teachers = DB::table('teachers')->get();
        $educationData = [
            ['title' => 'Bachelor of Science', 'university' => 'Royal University of Phnom Penh', 'graduation_year' => '2015-06-15'],
            ['title' => 'Master of Arts', 'university' => 'Norton University', 'graduation_year' => '2018-05-20'],
            ['title' => 'Bachelor of Education', 'university' => 'Pañasastra University', 'graduation_year' => '2016-04-10'],
            ['title' => 'Master of Science', 'university' => 'University of Cambodia', 'graduation_year' => '2019-07-08'],
            ['title' => 'Diploma in Teaching', 'university' => 'Royal University of Phnom Penh', 'graduation_year' => '2014-03-25'],
        ];

        foreach ($teachers as $teacher) {
            DB::table('teacher_education')->insert([
                'teacher_id' => $teacher->id,
                'title' => $educationData[($teacher->id - 1) % count($educationData)]['title'],
                'university' => $educationData[($teacher->id - 1) % count($educationData)]['university'],
                'graduation_year' => $educationData[($teacher->id - 1) % count($educationData)]['graduation_year'],
                'is_completed' => true,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
