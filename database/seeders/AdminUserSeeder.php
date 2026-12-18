<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Administrator',
                'email' => 'admin@irnisdev.com',
                'password' => 'Admin12345',
            ],
            [
                'name' => 'Administrator',
                'email' => 'administrator@irnisdev.com',
                'password' => 'Administrator123',
            ],
            [
                'name' => 'User Operator',
                'email' => 'operator@irnisdev.com',
                'password' => 'Operator123',
            ],
            [
                'name' => 'User Viewer',
                'email' => 'viewer@irnisdev.com',
                'password' => 'Viewer123',
            ],
        ];

        foreach ($users as $user) {

            User::updateOrCreate(
                [
                    'email' => $user['email'],
                ],
                [
                    'name' => $user['name'],
                    'password' => $user['password'],
                    'email_verified_at' => now(),
                ]
            );

        }
    }
}
