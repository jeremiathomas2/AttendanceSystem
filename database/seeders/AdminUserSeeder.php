<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin user
        User::updateOrCreate(
            ['email' => 'admin@attendance.com'],
            [
                'name' => 'Super Administrator',
                'email' => 'admin@attendance.com',
                'password' => Hash::make('Sudosu'),
                'role' => User::ROLE_SUPER_ADMIN,
                'phone' => '+1234567890',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // Create Admin user
        User::updateOrCreate(
            ['email' => 'hr.admin@attendance.com'],
            [
                'name' => 'HR Administrator',
                'email' => 'hr.admin@attendance.com',
                'password' => Hash::make('HRadmin123'),
                'role' => User::ROLE_ADMIN,
                'phone' => '+1234567891',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // Create Manager user
        User::updateOrCreate(
            ['email' => 'manager@attendance.com'],
            [
                'name' => 'Operations Manager',
                'email' => 'manager@attendance.com',
                'password' => Hash::make('Manager123'),
                'role' => User::ROLE_MANAGER,
                'phone' => '+1234567892',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // Create Supervisor user
        User::updateOrCreate(
            ['email' => 'supervisor@attendance.com'],
            [
                'name' => 'Floor Supervisor',
                'email' => 'supervisor@attendance.com',
                'password' => Hash::make('Supervisor123'),
                'role' => User::ROLE_SUPERVISOR,
                'phone' => '+1234567893',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // Create Regular User
        User::updateOrCreate(
            ['email' => 'user@attendance.com'],
            [
                'name' => 'Regular Employee',
                'email' => 'user@attendance.com',
                'password' => Hash::make('User123'),
                'role' => User::ROLE_USER,
                'phone' => '+1234567894',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $this->command->info('Admin users created successfully!');
        $this->command->info('Super Admin - Email: admin@attendance.com, Password: Sudosu');
        $this->command->info('Admin - Email: hr.admin@attendance.com, Password: HRadmin123');
        $this->command->info('Manager - Email: manager@attendance.com, Password: Manager123');
        $this->command->info('Supervisor - Email: supervisor@attendance.com, Password: Supervisor123');
        $this->command->info('User - Email: user@attendance.com, Password: User123');
    }
}
