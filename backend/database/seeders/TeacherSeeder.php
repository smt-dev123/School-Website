<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('teachers')->truncate();

        $teachers = [
            ['image_id' => 3, 'name' => 'លុយ សុមាត្រា', 'gender' => 'male', 'email' => 'smt@school.edu.kh', 'phone' => '0123456789', 'dob' => '2003-05-15'],
            ['image_id' => 4, 'name' => 'លុយ សុហិម៉ាទ្រិ', 'gender' => 'male', 'email' => 'shmt@school.edu.kh', 'phone' => '0123456790', 'dob' => '2001-08-20'],
            ['image_id' => 5, 'name' => 'ញ៉ែប រក្សា', 'gender' => 'male', 'email' => 'reaksa@school.edu.kh', 'phone' => '0123456791', 'dob' => '2004-03-10'],
        ];

        $positions = ['Computer Teacher', 'Computer Teacher', 'Science Teacher'];

        $roles = DB::table('teacher_roles')->get();

        foreach ($teachers as $index => $teacher) {
            DB::table('teachers')->insert([
                'user_id' => 1,
                'teacher_role_id' => $roles[($index % count($roles->toArray()))]->id,
                'name' => $teacher['name'],
                'gender' => $teacher['gender'],
                'phone' => $teacher['phone'],
                'email' => $teacher['email'],
                'dob' => $teacher['dob'],
                'position' => $positions[$index % count($positions)],
                'about' => 'An experienced and dedicated educator passionate about teaching and student development.',
                'image_id' => $teacher['image_id'],
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
