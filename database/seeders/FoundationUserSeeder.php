<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class FoundationUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $managementRole = Role::where('name', 'management')->first();
        $donorRole = Role::where('name', 'donor')->first();

        // Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@foundation.com'],
            [
                'name' => 'Foundation Administrator',
                'email' => 'admin@foundation.com',
                'password' => Hash::make('Admin@123456'),
                'role_id' => $adminRole->id,
                'phone' => '+1-555-0101',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Management User
        User::updateOrCreate(
            ['email' => 'management@foundation.com'],
            [
                'name' => 'Management User',
                'email' => 'management@foundation.com',
                'password' => Hash::make('Management@123456'),
                'role_id' => $managementRole->id,
                'phone' => '+1-555-0102',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Donor User
        User::updateOrCreate(
            ['email' => 'donor@foundation.com'],
            [
                'name' => 'Donor User',
                'email' => 'donor@foundation.com',
                'password' => Hash::make('Donor@123456'),
                'role_id' => $donorRole->id,
                'phone' => '+1-555-0103',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create additional demo users
        User::updateOrCreate(
            ['email' => 'john.doe@foundation.com'],
            [
                'name' => 'John Doe',
                'email' => 'john.doe@foundation.com',
                'password' => Hash::make('Password@123'),
                'role_id' => $donorRole->id,
                'phone' => '+1-555-0104',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'jane.smith@foundation.com'],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@foundation.com',
                'password' => Hash::make('Password@123'),
                'role_id' => $managementRole->id,
                'phone' => '+1-555-0105',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create inactive user for testing
        User::updateOrCreate(
            ['email' => 'inactive@foundation.com'],
            [
                'name' => 'Inactive User',
                'email' => 'inactive@foundation.com',
                'password' => Hash::make('Password@123'),
                'role_id' => $donorRole->id,
                'phone' => '+1-555-0106',
                'is_active' => false,
                'email_verified_at' => null,
            ]
        );
    }
}
