<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdditionalSubjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('additional_subjects')->truncate();
        DB::table('additional_subjects')->insert([
            ['name' => 'អប់រំកាយ និង កីឡា', 'core_list_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'សីលធម៌ ពលរដ្ឋវិទ្យា', 'core_list_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ព័ត៌មានវិទ្យា (IT) - កម្រិតមូលដ្ឋាន', 'core_list_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'កសិកម្ម (មុខវិជ្ជាអនុវត្តន៍)', 'core_list_id' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
