<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $username = env('ADMIN_USERNAME');
        $password = env('ADMIN_PASSWORD');

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin',
                'username' => $username,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );
    }
}
