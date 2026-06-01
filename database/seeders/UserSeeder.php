<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@autocare.com'],
            [
                'name' => 'Admin AutoCare',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $users = [
            ['name' => 'Budi Santoso', 'email' => 'budi@email.com'],
            ['name' => 'Andi Wijaya', 'email' => 'andi@email.com'],
            ['name' => 'Siti Aminah', 'email' => 'siti@email.com'],
            ['name' => 'Dedi Kurniawan', 'email' => 'dedi@email.com'],
            ['name' => 'Rina Susanti', 'email' => 'rina@email.com'],
            ['name' => 'Agus Pratama', 'email' => 'agus@email.com'],
            ['name' => 'Maya Indah', 'email' => 'maya@email.com'],
            ['name' => 'Hendra Gunawan', 'email' => 'hendra@email.com'],
            ['name' => 'Lina Marlina', 'email' => 'lina@email.com'],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar@email.com'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => 'user',
                ]
            );
        }
    }
}
