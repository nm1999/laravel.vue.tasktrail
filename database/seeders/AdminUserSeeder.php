<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed an admin user and role.
     */
    public function run(): void
    {
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@tasktrail.test'],
            [
                'firstname' => 'System',
                'surname' => 'Super Admin',
                'department' => 'Administration',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        UserRole::updateOrCreate(
            [
                'user_id' => $superAdmin->id,
                'role' => 'super_admin',
            ],
            []
        );
    }
}