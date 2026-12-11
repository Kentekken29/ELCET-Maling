<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('admin.user_password');

        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('Set ADMIN_USER_PASSWORD before running AdminUserSeeder.');
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@elearning.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make($password),
            ],
        );

        $admin->forceFill(['role' => 'admin'])->save();
    }
}
