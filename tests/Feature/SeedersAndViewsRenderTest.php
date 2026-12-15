<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeedersAndViewsRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_are_idempotent_and_all_role_pages_render_without_errors(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('roles', 4);
        $this->assertDatabaseCount('departments', 6);
        $this->assertDatabaseCount('companies', 104);
        $this->assertDatabaseCount('student_profiles', 105);
        $this->assertDatabaseCount('job_posts', 160);
        $this->assertDatabaseCount('placement_drives', 22);
        $this->assertDatabaseCount('applications', 190);
        $this->assertDatabaseCount('interviews', 65);
        $this->assertDatabaseCount('offers', 40);
        $this->assertDatabaseCount('notifications', 120);
        $this->assertDatabaseCount('activity_logs', 120);

        $student = User::where('email', 'aarav.student@careerconnect.test')->firstOrFail();
        $recruiter = User::where('email', 'recruiter@technova.test')->firstOrFail();
        $officer = User::where('email', 'officer@careerconnect.test')->firstOrFail();

        $adminRole = Role::where('slug', 'super_admin')->firstOrFail();
        $admin = User::factory()->create();
        $admin->role()->associate($adminRole);
        $admin->save();

        // Student pages
        $firstDrive = \App\Models\PlacementDrive::firstOrFail();
        $firstJob = \App\Models\Job::visibleToStudents()->firstOrFail();
        $firstCompany = \App\Models\Company::where('verification_status', 'approved')->whereNotNull('logo_path')->firstOrFail();

        foreach ([
            '/dashboard/student',
            '/student/profile',
            '/student/education',
            '/student/skills',
            '/student/resume',
            '/student/jobs',
            '/student/internships',
            '/student/saved-jobs',
            '/student/applications',
            '/student/drives',
            '/student/drives/' . $firstDrive->id,
            '/student/interviews',
            '/student/offers',
            '/notifications',
            '/settings',
        ] as $url) {
            $this->actingAs($student)->get($url)->assertOk();
        }

        // Recruiter pages
        foreach ([
            '/dashboard/recruiter',
            '/recruiter/company-profile',
            '/recruiter/jobs',
            '/recruiter/internships',
            '/recruiter/jobs/create',
            '/recruiter/applications',
            '/recruiter/interviews',
            '/recruiter/offers',
        ] as $url) {
            $this->actingAs($recruiter)->get($url)->assertOk();
        }

        // Placement Officer pages
        foreach ([
            '/dashboard/placement-officer',
            '/placement-officer/students',
            '/placement-officer/companies',
            '/placement-officer/jobs',
            '/placement-officer/drives',
            '/placement-officer/drives/create',
            '/placement-officer/applications',
            '/placement-officer/interviews',
            '/placement-officer/offers',
            '/placement-officer/announcements',
            '/placement-officer/reports',
            '/placement-officer/reports/print',
        ] as $url) {
            $this->actingAs($officer)->get($url)->assertOk();
        }

        // Super Admin pages
        foreach ([
            '/dashboard/admin',
            '/admin/users',
            '/admin/roles',
            '/admin/companies',
            '/admin/jobs',
            '/admin/internships',
            '/admin/users?role_slug=student',
            '/admin/system',
            '/admin/logs',
            '/admin/reports',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        // Guest & Public browse pages
        auth()->logout();
        foreach ([
            '/',
            '/jobs',
            '/jobs/' . $firstJob->id,
            '/internships',
            '/companies',
            '/companies/' . $firstCompany->id . '/logo',
            '/login',
            '/register',
            '/register/recruiter',
            '/forgot-password',
        ] as $url) {
            $resp = $this->get($url)->assertOk();
            if ($url === '/' || $url === '/login') {
                $resp->assertSee('data-theme-toggle', false);
                $resp->assertSee('window.CareerConnectTheme', false);
            }
        }
    }
}
