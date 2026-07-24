<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat akun Admin Master
        User::factory()->create([
            'name' => 'Admin Farmanime',
            'email' => 'admin@farmanime.com',
            'password' => Hash::make('000999pp'), // Passwordnya: password123
            'role' => 'admin', // Pastikan nama kolom di database kamu adalah 'is_admin'
        ]);
    }
}