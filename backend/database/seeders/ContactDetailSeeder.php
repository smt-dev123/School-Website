<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactDetailSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('contact_details')->truncate();
        DB::table('contact_details')->insert([
            [
                'note' => 'Main office contact information',
                'phone' => '855-23-123456',
                'email' => 'rolous@school.edu.kh',
                'address' => 'ភូមិដូនទាវ ឃុំរលួស ស្រុកប្រាសាទបាគង ខេត្តសៀមរាប',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
