<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeacherRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('teacher_roles')->truncate();

        DB::table('teacher_roles')->insert([
            [
                'name' => 'Senior Teacher',
                'description' => 'Experienced teacher with more than 5 years',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Junior Teacher',
                'description' => 'New teacher with less than 2 years',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lead Instructor',
                'description' => 'Instructor who leads training programs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Head Teacher',
                'description' => 'Head of department or subject area',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Specialist Teacher',
                'description' => 'Specialized subject area teacher',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
