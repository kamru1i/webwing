<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) config('webwing.demo_admin_email', 'demo@webwing.co.uk');
        $password = (string) config('webwing.demo_admin_password', 'WebWingDemo!2026');

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make($password),
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
