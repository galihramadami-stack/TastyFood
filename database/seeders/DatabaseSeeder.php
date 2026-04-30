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
        // Buat Admin Utama
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@tastyfood.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Buat Member Contoh
        User::create([
            'name' => 'Member Tasty',
            'email' => 'member@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'member',
        ]);
    }
}
