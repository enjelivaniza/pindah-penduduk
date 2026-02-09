<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user admin untuk login
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin2@example.com'],
            [
                'name' => 'Admin2',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Buat user pengguna biasa
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => Hash::make('user123'),
                'role' => 'pengguna',
                'email_verified_at' => now(),
            ]
        );

        // Buat user pengguna kedua
        User::firstOrCreate(
            ['email' => 'user2@example.com'],
            [
                'name' => 'User 2',
                'password' => Hash::make('user123'),
                'role' => 'pengguna',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Users created successfully!');
        $this->command->info('Admin: admin@example.com / admin123');
        $this->command->info('User: user@example.com / user123');
        $this->command->info('User 2: user2@example.com / user123');
    }
}
