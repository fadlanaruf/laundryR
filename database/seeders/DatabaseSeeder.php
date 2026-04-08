<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'no_hp' => '6281234567890',
            'email' => 'admin@laundryr.com',
            'alamat' => 'Jl. Admin No. 1, Jakarta',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Create sample client
        User::create([
            'name' => 'John Doe',
            'no_hp' => '6289876543210',
            'email' => 'john@example.com',
            'alamat' => 'Jl. Contoh No. 123, Jakarta',
            'role' => 'klien',
            'password' => Hash::make('password'),
        ]);
    }
}
