<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Department;
use App\Models\JobCategory;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Computer Engineering', 'code' => 'CE', 'description' => 'Computer Engineering and Software Systems'],
            ['name' => 'Artificial Intelligence & Data Science', 'code' => 'AIDS', 'description' => 'AI, ML and Data Science'],
            ['name' => 'Information Technology', 'code' => 'IT', 'description' => 'Information Technology & Cloud Systems'],
            ['name' => 'Electronics & Telecommunication', 'code' => 'ENTC', 'description' => 'Embedded Systems & Networking'],
            ['name' => 'Mechanical Engineering', 'code' => 'MECH', 'description' => 'Core Mechanical & Manufacturing'],
            ['name' => 'Management Studies', 'code' => 'MBA', 'description' => 'Business Administration & HR'],
        ];

        foreach ($departments as $dept) {
            Department::updateOrCreate(['code' => $dept['code']], $dept);
        }

        $ce = Department::where('code', 'CE')->first();
        $aids = Department::where('code', 'AIDS')->first();
        $it = Department::where('code', 'IT')->first();
        $mba = Department::where('code', 'MBA')->first();

        $courses = [
            ['department_id' => $ce?->id, 'name' => 'B.Tech Computer Engineering', 'code' => 'BTECH-CE', 'duration_years' => 4],
            ['department_id' => $aids?->id, 'name' => 'B.Tech AI & Data Science', 'code' => 'BTECH-AIDS', 'duration_years' => 4],
            ['department_id' => $it?->id, 'name' => 'B.Tech Information Technology', 'code' => 'BTECH-IT', 'duration_years' => 4],
            ['department_id' => $ce?->id, 'name' => 'MCA', 'code' => 'MCA', 'duration_years' => 2],
            ['department_id' => $mba?->id, 'name' => 'MBA Human Resources', 'code' => 'MBA-HR', 'duration_years' => 2],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['department_id' => $course['department_id'], 'name' => $course['name']],
                $course
            );
        }

        AcademicYear::updateOrCreate(
            ['name' => '2025-2026'],
            ['start_date' => '2025-07-01', 'end_date' => '2026-06-30', 'is_current' => false]
        );
        AcademicYear::updateOrCreate(
            ['name' => '2026-2027'],
            ['start_date' => '2026-07-01', 'end_date' => '2027-06-30', 'is_current' => true]
        );

        $categories = [
            'Software Engineering',
            'Data Science & AI',
            'Cloud & DevOps',
            'UI/UX & Product Design',
            'Human Resources & Operations',
            'Business & Finance',
        ];

        foreach ($categories as $cat) {
            JobCategory::updateOrCreate(
                ['slug' => Str::slug($cat)],
                ['name' => $cat, 'is_active' => true]
            );
        }

        Setting::setValue('app_name', 'CareerConnect', 'general', 'string', 'Application Name');
        Setting::setValue('require_job_moderation', false, 'moderation', 'boolean', 'Require Job Moderation');
        Setting::setValue('allow_recruiter_registration', true, 'auth', 'boolean', 'Allow Recruiter Self-Registration');
        Setting::setValue('email_notifications_enabled', false, 'notifications', 'boolean', 'Enable Email Notifications');
        Setting::setValue('notify_students_on_new_job', true, 'notifications', 'boolean', 'Notify Students on New Jobs');
        Setting::setValue('max_active_applications', 25, 'general', 'integer', 'Max Applications Per Student');
    }
}
