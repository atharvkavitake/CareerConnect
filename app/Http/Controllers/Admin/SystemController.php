<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Department;
use App\Models\JobCategory;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SystemController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('courses')->orderBy('name')->get();
        $courses = Course::with('department')->orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('name')->get();
        $categories = JobCategory::withCount('jobs')->orderBy('name')->get();

        $settings = [
            'app_name' => Setting::getValue('app_name', config('app.name')),
            'require_job_moderation' => Setting::getValue('require_job_moderation', false),
            'allow_recruiter_registration' => Setting::getValue('allow_recruiter_registration', true),
            'email_notifications_enabled' => Setting::getValue('email_notifications_enabled', false),
            'notify_students_on_new_job' => Setting::getValue('notify_students_on_new_job', true),
            'max_active_applications' => Setting::getValue('max_active_applications', 25),
        ];

        return view('dashboards.admin.system', compact(
            'departments',
            'courses',
            'academicYears',
            'categories',
            'settings'
        ));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:100'],
            'max_active_applications' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        Setting::setValue('app_name', $validated['app_name'], 'general', 'string', 'Application Name');
        Setting::setValue('max_active_applications', $validated['max_active_applications'], 'general', 'integer', 'Max Applications Per Student');
        Setting::setValue('require_job_moderation', $request->boolean('require_job_moderation'), 'moderation', 'boolean', 'Require Job Moderation');
        Setting::setValue('allow_recruiter_registration', $request->boolean('allow_recruiter_registration'), 'auth', 'boolean', 'Allow Recruiter Self-Registration');
        Setting::setValue('email_notifications_enabled', $request->boolean('email_notifications_enabled'), 'notifications', 'boolean', 'Enable Email Notifications');
        Setting::setValue('notify_students_on_new_job', $request->boolean('notify_students_on_new_job'), 'notifications', 'boolean', 'Notify Students on New Jobs');

        ActivityLogger::log('admin.settings_updated', 'Updated system application and notification settings.');

        return back()->with('success', 'System settings saved successfully.');
    }

    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:departments,name'],
            'code' => ['nullable', 'string', 'max:20', 'unique:departments,code'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $dept = Department::create($validated);
        ActivityLogger::log('admin.department_created', "Created department '{$dept->name}'.", $dept);

        return back()->with('success', 'Department added.');
    }

    public function destroyDepartment(Department $department)
    {
        $name = $department->name;
        $department->delete();
        ActivityLogger::log('admin.department_deleted', "Deleted department '{$name}'.");

        return back()->with('success', 'Department deleted.');
    }

    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:20'],
            'duration_years' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $course = Course::create($validated);
        ActivityLogger::log('admin.course_created', "Created course '{$course->name}'.", $course);

        return back()->with('success', 'Course added.');
    }

    public function destroyCourse(Course $course)
    {
        $name = $course->name;
        $course->delete();
        ActivityLogger::log('admin.course_deleted', "Deleted course '{$name}'.");

        return back()->with('success', 'Course deleted.');
    }

    public function storeAcademicYear(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:academic_years,name'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('is_current')) {
            AcademicYear::query()->update(['is_current' => false]);
        }

        $year = AcademicYear::create([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'is_current' => $request->boolean('is_current'),
        ]);

        ActivityLogger::log('admin.academic_year_created', "Created academic year '{$year->name}'.", $year);

        return back()->with('success', 'Academic year added.');
    }

    public function setCurrentAcademicYear(AcademicYear $academicYear)
    {
        AcademicYear::query()->update(['is_current' => false]);
        $academicYear->update(['is_current' => true]);

        return back()->with('success', "{$academicYear->name} set as current academic year.");
    }

    public function destroyAcademicYear(AcademicYear $academicYear)
    {
        $academicYear->delete();

        return back()->with('success', 'Academic year deleted.');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:job_categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $cat = JobCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        ActivityLogger::log('admin.category_created', "Created job category '{$cat->name}'.", $cat);

        return back()->with('success', 'Job category added.');
    }

    public function destroyCategory(JobCategory $jobCategory)
    {
        $jobCategory->delete();

        return back()->with('success', 'Job category deleted.');
    }
}
