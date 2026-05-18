<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'phone' => '0500000001',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'User 1',
            'email' => 'user1@example.com',
            'phone' => '0500000002',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'User 2',
            'email' => 'user2@example.com',
            'phone' => '0500000003',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);
    }
}