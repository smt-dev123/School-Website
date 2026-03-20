<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LatestNewSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('latest_news')->truncate();
        DB::table('latest_news')->insert([
            ['latest_new_tag_id' => 1, 'title' => 'ពិព័រណ៍វិទ្យាសាស្ត្រឈ្នះពានរង្វាន់ជាតិ ', 'description' => 'សិស្សានុសិស្សរបស់យើងបានឈ្នះការប្រកួតថ្នាក់ជាតិ', 'image_id' => 10, 'slug' => 'new-course', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['latest_new_tag_id' => 2, 'title' => 'ពិធីបុណ្យអកអំបុក', 'description' => 'សូមអញ្ជើញចូលរួមពិធីអបអរសាទរបុណ្យអកអំបុករបស់យើង', 'image_id' => 10, 'slug' => 'maintenance', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['latest_new_tag_id' => 3, 'title' => 'កាលបរិច្ឆេទឈប់សម្រាកសម្រាប់ការដាក់ពាក្យដំបូង ', 'description' => 'រំលឹកថាពាក្យសុំសម្រេចចិត្តដំបូងត្រូវតែដាក់ជូននៅចុងខែនេះ', 'image_id' => 10, 'slug' => 'holiday', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
