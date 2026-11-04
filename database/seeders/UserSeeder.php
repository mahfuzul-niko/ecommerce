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
        $users = [
            [
                'name' => 'Admin User',
                'username' => 'admin',
                'email' => 'admin@gmail.com',
                'phone' => '01700000001',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Agent User',
                'username' => 'agent',
                'email' => 'agent@gmail.com',
                'phone' => '01700000002',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Agent Typo User',
                'username' => 'agent_typo',
                'email' => 'agent@gamil.com',
                'phone' => '01700000003',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Regular User',
                'username' => 'user',
                'email' => 'user@gmail.com',
                'phone' => '01700000004',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Mahfuzul Islam',
                'username' => 'mahfuzul',
                'email' => 'mahfuzul@gmail.com',
                'phone' => '01700000005',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData,
            );
        }
    }
}
