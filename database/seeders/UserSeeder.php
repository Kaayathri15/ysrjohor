<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        $managementRole = \App\Models\Role::where('name', 'management')->first();
        $donorRole = \App\Models\Role::where('name', 'donor')->first();

        $users = [
            [
                'name' => 'System Administrator',
                'email' => 'admin@foundation.com',
                'password' => bcrypt('Admin@123456'),
                'role_id' => $adminRole->id,
                'phone' => '+966501234567',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Management User',
                'email' => 'management@foundation.com',
                'password' => bcrypt('Management@123456'),
                'role_id' => $managementRole->id,
                'phone' => '+966501234568',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Donor User',
                'email' => 'donor@foundation.com',
                'password' => bcrypt('Donor@123456'),
                'role_id' => $donorRole->id,
                'phone' => '+966501234569',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            \App\Models\User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
