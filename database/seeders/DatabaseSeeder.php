<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create a test admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // password is 'password'
            'role' => 'admin',
        ]);

        // Create a test vet
        User::factory()->create([
            'name' => 'Dr. Smith',
            'email' => 'vet@example.com',
            'password' => Hash::make('password'),
            'role' => 'vet',
        ]);
    }
}
