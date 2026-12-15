<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Student',
                'slug' => 'student',
                'description' => 'Access student dashboard and placement opportunities.',
                'permissions' => json_encode(['manage_profile', 'browse_jobs']),
                'is_system' => true,
            ],
            [
                'name' => 'Recruiter',
                'slug' => 'recruiter',
                'description' => 'Manage company profile and recruitment activities.',
                'permissions' => json_encode(['manage_company', 'manage_jobs', 'manage_applicants', 'manage_offers']),
                'is_system' => true,
            ],
            [
                'name' => 'Placement Officer',
                'slug' => 'placement_officer',
                'description' => 'Manage campus placement activities and students.',
                'permissions' => json_encode(['verify_companies', 'manage_drives', 'manage_students', 'moderate_jobs', 'publish_announcements', 'view_reports']),
                'is_system' => true,
            ],
            [
                'name' => 'Super Admin',
                'slug' => 'super_admin',
                'description' => 'Manage the complete CareerConnect platform.',
                'permissions' => json_encode(array_keys(\App\Models\Role::availablePermissions())),
                'is_system' => true,
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                array_merge($role, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
