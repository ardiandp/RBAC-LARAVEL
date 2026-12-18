<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@irnisdev.com'],
            [
                'name' => 'Super Administrator',
                'password' => 'Admin12345',
                'email_verified_at' => now(),
            ]
        );
    }
}