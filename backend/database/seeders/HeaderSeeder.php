<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HeaderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('headers')->truncate();
        DB::table('headers')->insert([
            [
                'home' => 'Home',
                'curriculum' => 'Curriculum',
                'exam' => 'Exams',
                'club' => 'Clubs',
                'blog' => 'Blog',
                'contact' => 'Contact',
                'about' => 'About Us',
                'footer' => 'Footer Content',
                'home_description' => 'Welcome to our learning platform',
                'curriculum_description' => 'Explore our curriculum',
                'exam_description' => 'Practice exams',
                'club_description' => 'Join clubs',
                'blog_description' => 'Read blog posts',
                'contact_description' => 'Get in touch',
                'about_description' => 'Learn about us',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}