<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::upsert(
            [
                'name' => 'SMT',
                'phone' => '061872387',
                'email' => 'smt@gamil.com',
                'user_role_id' => '1',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            ['email'],
            ['name', 'phone', 'user_role_id', 'password', 'email_verified_at', 'created_at', 'updated_at']
        );
    }
}
