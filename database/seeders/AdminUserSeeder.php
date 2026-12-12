<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@foodking.test')],
            [
                'name' => 'Food King Admin',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Password!12345')),
                'role' => UserRole::SuperAdmin,
                'is_active' => true,
                'must_change_password' => true,
            ]
        );
    }
}
