<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Full system access with all permissions',
                'permissions' => [
                    'users.manage',
                    'roles.manage',
                    'campaigns.manage',
                    'donors.manage',
                    'donations.manage',
                    'events.manage',
                    'volunteers.manage',
                    'blog.manage',
                    'pages.manage',
                    'documents.manage',
                    'reports.view',
                    'settings.manage',
                    'email_templates.manage',
                    'contact_messages.manage'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'management',
                'display_name' => 'Management',
                'description' => 'Management level access with limited administrative permissions',
                'permissions' => [
                    'campaigns.manage',
                    'donors.view',
                    'donations.manage',
                    'events.manage',
                    'volunteers.manage',
                    'blog.manage',
                    'pages.manage',
                    'documents.manage',
                    'reports.view',
                    'contact_messages.manage'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'donor',
                'display_name' => 'Donor',
                'description' => 'Donor access with limited permissions',
                'permissions' => [
                    'events.view',
                    'donors.view',
                    'blog.view',
                    'pages.view',
                    'documents.view'
                ],
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }
    }
}
