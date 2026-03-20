<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('clubs')->truncate();
        DB::table('clubs')->insert([
            ['club_type_id' => 1, 'teacher_id' => 1, 'name' => 'ក្លឹបវិទ្យាសាស្ត្រ និង រ៉ូបូត', 'description' => 'រៀនសរសេរកូដ និងសាងសង់មនុស្សយន្តតូចៗសម្រាប់ចូលរួមការប្រកួតប្រជែង។ ', 'is_active' => 1, 'index' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['club_type_id' => 1, 'teacher_id' => 1, 'name' => 'ក្លឹបវិទ្យាសាស្ត្រ និង រ៉ូបូត', 'description' => 'រៀនសរសេរកូដ និងសាងសង់មនុស្សយន្តតូចៗសម្រាប់ចូលរួមការប្រកួតប្រជែង។ ', 'is_active' => 1, 'index' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['club_type_id' => 1, 'teacher_id' => 1, 'name' => 'ក្លឹបវិទ្យាសាស្ត្រ និង រ៉ូបូត', 'description' => 'រៀនសរសេរកូដ និងសាងសង់មនុស្សយន្តតូចៗសម្រាប់ចូលរួមការប្រកួតប្រជែង។ ', 'is_active' => 1, 'index' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['club_type_id' => 2, 'teacher_id' => 3, 'name' => 'ការតភ្លើង និងរៀបចំសួនច្បារ', 'description' => 'ការតភ្លើង និងរៀបចំសួនច្បារ។ ', 'is_active' => 1, 'index' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['club_type_id' => 2, 'teacher_id' => 3, 'name' => 'ការតភ្លើង និងរៀបចំសួនច្បារ', 'description' => 'ការតភ្លើង និងរៀបចំសួនច្បារ។ ', 'is_active' => 1, 'index' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['club_type_id' => 2, 'teacher_id' => 3, 'name' => 'ការតភ្លើង និងរៀបចំសួនច្បារ', 'description' => 'ការតភ្លើង និងរៀបចំសួនច្បារ។ ', 'is_active' => 1, 'index' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
