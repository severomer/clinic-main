<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder2 extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();


        // Create a test vet
        User::factory()->create([
            'name' => 'Vet. Hasan',
            'email' => 'hasan@example.com',
            'password' => Hash::make('password'),
            'role' => 'vet',
        ]);
    }
}
