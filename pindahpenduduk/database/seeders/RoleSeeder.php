<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user admin
        User::firstOrCreate(
            ['email' => 'admin@pindahpenduduk.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Buat user pengguna
        User::firstOrCreate(
            ['email' => 'pengguna@pindahpenduduk.com'],
            [
                'name' => 'Pengguna',
                'password' => Hash::make('password'),
                'role' => 'pengguna',
                'email_verified_at' => now(),
            ]
        );

        // Buat user loket2
        User::firstOrCreate(
            ['email' => 'loket2@pindahpenduduk.com'],
            [
                'name' => 'Loket 2',
                'password' => Hash::make('password'),
                'role' => 'loket2',
                'email_verified_at' => now(),
            ]
        );

        // Buat user loket3
        User::firstOrCreate(
            ['email' => 'loket3@pindahpenduduk.com'],
            [
                'name' => 'Loket 3',
                'password' => Hash::make('password'),
                'role' => 'loket3',
                'email_verified_at' => now(),
            ]
        );

        // Buat user loket6
        User::firstOrCreate(
            ['email' => 'loket6@pindahpenduduk.com'],
            [
                'name' => 'Loket 6',
                'password' => Hash::make('password'),
                'role' => 'loket6',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Role users created successfully!');
        $this->command->info('Default password for all users: password');
    }
}
