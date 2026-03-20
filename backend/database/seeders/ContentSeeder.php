<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contents')->truncate();

        $contents = [
            ['title' => 'Introduction to Mathematics', 'content' => 'Basic concepts and fundamentals of mathematics', 'type_id' => 1, 'image_id' => 1],
            ['title' => 'English Grammar Basics', 'content' => 'Learn essential English grammar rules', 'type_id' => 2, 'image_id' => 1],
            ['title' => 'Science Fundamentals', 'content' => 'Explore basic science concepts', 'type_id' => 3, 'image_id' => 1],
            ['title' => 'World History Overview', 'content' => 'Understanding major historical events', 'type_id' => 4, 'image_id' => 1],
            ['title' => 'Geography Essentials', 'content' => 'Learning about world geography', 'type_id' => 5, 'image_id' => 1],
        ];

        $teachers = DB::table('teachers')->get();
        $contentTypes = DB::table('content_types')->get();
        $counter = 0;

        foreach ($teachers as $teacherIndex => $teacher) {
            for ($i = 0; $i < 3; $i++) {
                $contentIndex = ($teacherIndex * 3 + $i) % count($contents);
                $baseSlug = strtolower(str_replace(' ', '-', $contents[$contentIndex]['title']));
                $slug = $counter > 0 ? $baseSlug . '-' . $counter : $baseSlug;

                DB::table('contents')->insert([
                    'teacher_id' => $teacher->id,
                    'content_type_id' => $contentTypes[($contentIndex % count($contentTypes->toArray()))]->id,
                    'title' => $contents[$contentIndex]['title'],
                    'content' => $contents[$contentIndex]['content'],
                    'image_id' => (($contentIndex + 6) <= 16) ? $contentIndex + 6 : 6,
                    'slug' => $slug,
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $counter++;
            }
        }
    }
}
