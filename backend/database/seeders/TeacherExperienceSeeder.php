<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeacherExperienceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('teacher_experiences')->truncate();

        $experiences = [
            ['title' => 'Math Instructor', 'position' => 'Senior Instructor', 'start_date' => '2015-01-15', 'end_date' => '2018-12-31'],
            ['title' => 'English Instructor', 'position' => 'Junior Instructor', 'start_date' => '2018-02-01', 'end_date' => '2020-06-30'],
            ['title' => 'Science Teacher', 'position' => 'Lead Teacher', 'start_date' => '2016-07-01', 'end_date' => '2019-12-31'],
            ['title' => 'Head Teacher', 'position' => 'Department Head', 'start_date' => '2014-01-01', 'end_date' => '2021-06-30'],
            ['title' => 'History Instructor', 'position' => 'Assistant Teacher', 'start_date' => '2017-08-15', 'end_date' => '2021-07-31'],
        ];

        $teachers = DB::table('teachers')->get();

        foreach ($teachers as $index => $teacher) {
            DB::table('teacher_experiences')->insert([
                'teacher_id' => $teacher->id,
                'title' => $experiences[($index % count($experiences))]['title'],
                'position' => $experiences[($index % count($experiences))]['position'],
                'start_date' => $experiences[($index % count($experiences))]['start_date'],
                'end_date' => $experiences[($index % count($experiences))]['end_date'],
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
