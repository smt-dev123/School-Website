<?php

namespace Database\Seeders;

use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UserRole::upsert(
            [
                ['id' => '1', 'name' => 'superAdmin'],
                ['id' => '2', 'name' => 'admin'],
                ['id' => '3', 'name' => 'teacher'],
                ['id' => '4', 'name' => 'user'],
            ],
            ['id'],
            ['name']
        );
    }
}
