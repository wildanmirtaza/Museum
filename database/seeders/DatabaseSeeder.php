<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin account for testing
        User::create([
            'name' => 'Admin Museum',
            'email' => 'admin@museum.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);
    }
}
