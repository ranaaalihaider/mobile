<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], // Key by email to find existing admin
            [
                'phone' => '+923001234567',
                'name' => 'Super Admin',
                'password' => null,
                'role' => 'admin',
                'status' => 'active',
                'otp_code' => null,
                'email_verified_at' => now(),
            ]
        );
    }
}
