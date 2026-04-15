<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
        \App\Models\User::create([
            'name' => 'Staff',
            'username' => 'staff',
            'email' => 'staff@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'staff',
        ]);
    }
}
