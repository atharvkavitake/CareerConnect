<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'permissions',
        'is_system',
    ];

    protected function casts(): array
    {
        return [
            'permissions' => 'array',
            'is_system' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public static function availablePermissions(): array
    {
        return [
            'manage_profile' => 'Manage Own Profile & Resume',
            'browse_jobs' => 'Browse & Apply for Jobs / Internships',
            'manage_company' => 'Manage Company Profile',
            'manage_jobs' => 'Create, Edit & Publish Jobs/Internships',
            'manage_applicants' => 'Review Applicants & Schedule Interviews',
            'manage_offers' => 'Issue & Track Job Offers',
            'verify_companies' => 'Approve / Reject / Suspend Companies',
            'manage_drives' => 'Create & Manage Placement Drives',
            'manage_students' => 'Manage Student Eligibility & Records',
            'moderate_jobs' => 'Moderate & Close Job Listings',
            'publish_announcements' => 'Publish Placement Announcements',
            'view_reports' => 'View & Export Placement Reports',
            'manage_users' => 'Create, Edit, Suspend & Delete Users',
            'manage_roles' => 'Manage Roles & Permissions',
            'manage_system' => 'Manage Departments, Courses & System Settings',
            'view_activity_logs' => 'View Platform Audit & Activity Logs',
        ];
    }
}
