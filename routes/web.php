<?php

use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportAndLogController as AdminReportAndLogController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\SystemController as AdminSystemController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RecruiterRegistrationController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicBrowseController;
use App\Http\Controllers\PlacementOfficer\AnnouncementController as OfficerAnnouncementController;
use App\Http\Controllers\PlacementOfficer\ApplicationController as OfficerApplicationController;
use App\Http\Controllers\PlacementOfficer\CompanyVerificationController;
use App\Http\Controllers\PlacementOfficer\DashboardController as OfficerDashboardController;
use App\Http\Controllers\PlacementOfficer\JobManagementController as OfficerJobManagementController;
use App\Http\Controllers\PlacementOfficer\PlacementDriveController;
use App\Http\Controllers\PlacementOfficer\ReportController as OfficerReportController;
use App\Http\Controllers\PlacementOfficer\StudentController as OfficerStudentController;
use App\Http\Controllers\Recruiter\ApplicationController as RecruiterApplicationController;
use App\Http\Controllers\Recruiter\CompanyProfileController;
use App\Http\Controllers\Recruiter\DashboardController as RecruiterDashboardController;
use App\Http\Controllers\Recruiter\InterviewController as RecruiterInterviewController;
use App\Http\Controllers\Recruiter\JobController as RecruiterJobController;
use App\Http\Controllers\Recruiter\OfferController as RecruiterOfferController;
use App\Http\Controllers\Student\ApplicationController as StudentApplicationController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\DriveController as StudentDriveController;
use App\Http\Controllers\Student\EducationRecordController;
use App\Http\Controllers\Student\InterviewController as StudentInterviewController;
use App\Http\Controllers\Student\JobListingController;
use App\Http\Controllers\Student\OfferController as StudentOfferController;
use App\Http\Controllers\Student\SavedJobController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentResumeController;
use App\Http\Controllers\StudentSkillController;
use Illuminate\Support\Facades\Route;

// Public Portal & Browse Routes
Route::get('/', [PublicBrowseController::class, 'home'])->name('home');
Route::get('/jobs', [PublicBrowseController::class, 'jobs'])->name('public.jobs.index');
Route::get('/jobs/{job}', [PublicBrowseController::class, 'showJob'])->name('public.jobs.show');
Route::get('/internships', [PublicBrowseController::class, 'internships'])->name('public.internships.index');
Route::get('/companies', [PublicBrowseController::class, 'companies'])->name('public.companies.index');
Route::get('/companies/{company}/logo', [CompanyProfileController::class, 'logo'])->name('companies.logo');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    // Student Registration
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    // Recruiter Registration
    Route::get('/register/recruiter', [RecruiterRegistrationController::class, 'create'])->name('register.recruiter');
    Route::post('/register/recruiter', [RecruiterRegistrationController::class, 'store'])->name('register.recruiter.store');

    // Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    // Password Reset
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

// Authenticated Shared Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Account & Theme Settings
    Route::get('/settings', [AccountSettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [AccountSettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [AccountSettingsController::class, 'updatePassword'])->name('settings.password');

    // Protected student avatar streaming route
    Route::get('/student/profile/{studentProfile}/avatar', [StudentProfileController::class, 'avatar'])->name('student.profile.avatar');
});

// Student Module Routes
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard/student', StudentDashboardController::class)->name('dashboard.student');

    // Profile
    Route::get('/student/profile', [StudentProfileController::class, 'edit'])->name('student.profile.edit');
    Route::put('/student/profile', [StudentProfileController::class, 'update'])->name('student.profile.update');

    // Academic / Education Records
    Route::get('/student/education', [EducationRecordController::class, 'index'])->name('student.education.index');
    Route::post('/student/education', [EducationRecordController::class, 'store'])->name('student.education.store');
    Route::put('/student/education/{educationRecord}', [EducationRecordController::class, 'update'])->name('student.education.update');
    Route::delete('/student/education/{educationRecord}', [EducationRecordController::class, 'destroy'])->name('student.education.destroy');

    // Skills
    Route::get('/student/skills', [StudentSkillController::class, 'edit'])->name('student.skills.edit');
    Route::put('/student/skills', [StudentSkillController::class, 'update'])->name('student.skills.update');
    Route::post('/student/skills/custom', [StudentSkillController::class, 'storeCustom'])->name('student.skills.custom');

    // Resume
    Route::get('/student/resume', [StudentResumeController::class, 'edit'])->name('student.resume.edit');
    Route::post('/student/resume', [StudentResumeController::class, 'update'])->name('student.resume.update');
    Route::get('/student/resume/preview', [StudentResumeController::class, 'preview'])->name('student.resume.preview');
    Route::get('/student/resume/download', [StudentResumeController::class, 'download'])->name('student.resume.download');
    Route::delete('/student/resume', [StudentResumeController::class, 'destroy'])->name('student.resume.destroy');
    Route::delete('/student/resume/history/{resumeHistory}', [StudentResumeController::class, 'destroyHistory'])->name('student.resume.history.destroy');

    // Jobs, Internships, Saved Jobs & Applications
    Route::get('/student/jobs', [JobListingController::class, 'index'])->name('student.jobs.index');
    Route::get('/student/internships', [JobListingController::class, 'internships'])->name('student.internships.index');
    Route::get('/student/jobs/{job}', [JobListingController::class, 'show'])->name('student.jobs.show');
    Route::post('/student/jobs/{job}/save', [SavedJobController::class, 'toggle'])->name('student.jobs.save');
    Route::post('/student/jobs/{job}/apply', [StudentApplicationController::class, 'store'])->name('student.jobs.apply');
    Route::get('/student/saved-jobs', [SavedJobController::class, 'index'])->name('student.saved-jobs.index');

    Route::get('/student/applications', [StudentApplicationController::class, 'index'])->name('student.applications.index');
    Route::patch('/student/applications/{application}/withdraw', [StudentApplicationController::class, 'withdraw'])->name('student.applications.withdraw');

    // Drives, Interviews & Offers
    Route::get('/student/drives', [StudentDriveController::class, 'index'])->name('student.drives.index');
    Route::get('/student/drives/{drive}', [StudentDriveController::class, 'show'])->name('student.drives.show');
    Route::post('/student/drives/{drive}/register', [StudentDriveController::class, 'register'])->name('student.drives.register');
    Route::get('/student/interviews', [StudentInterviewController::class, 'index'])->name('student.interviews.index');
    Route::get('/student/offers', [StudentOfferController::class, 'index'])->name('student.offers.index');
    Route::post('/student/offers/{offer}/respond', [StudentOfferController::class, 'respond'])->name('student.offers.respond');
});

// Recruiter Module Routes
Route::middleware(['auth', 'role:recruiter'])->group(function () {
    Route::get('/dashboard/recruiter', RecruiterDashboardController::class)->name('dashboard.recruiter');

    // Company Profile
    Route::get('/recruiter/company-profile', [CompanyProfileController::class, 'edit'])->name('recruiter.company.edit');
    Route::put('/recruiter/company-profile', [CompanyProfileController::class, 'update'])->name('recruiter.company.update');

    // Jobs & Internships
    Route::get('/recruiter/jobs', [RecruiterJobController::class, 'index'])->name('recruiter.jobs.index');
    Route::get('/recruiter/internships', [RecruiterJobController::class, 'internships'])->name('recruiter.internships.index');
    Route::get('/recruiter/jobs/create', [RecruiterJobController::class, 'create'])->name('recruiter.jobs.create');
    Route::post('/recruiter/jobs', [RecruiterJobController::class, 'store'])->name('recruiter.jobs.store');
    Route::get('/recruiter/jobs/{job}/edit', [RecruiterJobController::class, 'edit'])->name('recruiter.jobs.edit');
    Route::put('/recruiter/jobs/{job}', [RecruiterJobController::class, 'update'])->name('recruiter.jobs.update');
    Route::patch('/recruiter/jobs/{job}/status', [RecruiterJobController::class, 'updateStatus'])->name('recruiter.jobs.status');
    Route::delete('/recruiter/jobs/{job}', [RecruiterJobController::class, 'destroy'])->name('recruiter.jobs.destroy');

    // Applicant Management
    Route::get('/recruiter/applications', [RecruiterApplicationController::class, 'index'])->name('recruiter.applications.index');
    Route::get('/recruiter/applications/{application}', [RecruiterApplicationController::class, 'show'])->name('recruiter.applications.show');
    Route::patch('/recruiter/applications/{application}/status', [RecruiterApplicationController::class, 'updateStatus'])->name('recruiter.applications.status');
    Route::get('/recruiter/applications/{application}/resume/download', [RecruiterApplicationController::class, 'downloadResume'])->name('recruiter.applications.resume.download');
    Route::get('/recruiter/applications/{application}/resume/preview', [RecruiterApplicationController::class, 'previewResume'])->name('recruiter.applications.resume.preview');

    // Interviews & Feedback
    Route::get('/recruiter/interviews', [RecruiterInterviewController::class, 'index'])->name('recruiter.interviews.index');
    Route::post('/recruiter/applications/{application}/interviews', [RecruiterInterviewController::class, 'store'])->name('recruiter.interviews.store');
    Route::put('/recruiter/interviews/{interview}', [RecruiterInterviewController::class, 'update'])->name('recruiter.interviews.update');
    Route::post('/recruiter/interviews/{interview}/feedback', [RecruiterInterviewController::class, 'storeFeedback'])->name('recruiter.interviews.feedback');

    // Offers
    Route::get('/recruiter/offers', [RecruiterOfferController::class, 'index'])->name('recruiter.offers.index');
    Route::post('/recruiter/applications/{application}/offers', [RecruiterOfferController::class, 'store'])->name('recruiter.offers.store');
    Route::patch('/recruiter/offers/{offer}/withdraw', [RecruiterOfferController::class, 'withdraw'])->name('recruiter.offers.withdraw');
});

// Placement Officer Module Routes
Route::middleware(['auth', 'role:placement_officer'])->group(function () {
    Route::get('/dashboard/placement-officer', OfficerDashboardController::class)->name('dashboard.placement-officer');

    // Students
    Route::get('/placement-officer/students', [OfficerStudentController::class, 'index'])->name('placement.students.index');
    Route::get('/placement-officer/students/{studentProfile}', [OfficerStudentController::class, 'show'])->name('placement.students.show');
    Route::patch('/placement-officer/students/{studentProfile}/eligibility', [OfficerStudentController::class, 'updateEligibility'])->name('placement.students.eligibility');
    Route::get('/placement-officer/students/{studentProfile}/resume', [OfficerStudentController::class, 'downloadResume'])->name('placement.students.resume');

    // Companies
    Route::get('/placement-officer/companies', [CompanyVerificationController::class, 'index'])->name('placement.companies.index');
    Route::patch('/placement-officer/companies/{company}', [CompanyVerificationController::class, 'update'])->name('placement.companies.update');

    // Job Moderation
    Route::get('/placement-officer/jobs', [OfficerJobManagementController::class, 'index'])->name('placement.jobs.index');
    Route::patch('/placement-officer/jobs/{job}/moderate', [OfficerJobManagementController::class, 'moderate'])->name('placement.jobs.moderate');
    Route::post('/placement-officer/jobs/close-expired', [OfficerJobManagementController::class, 'closeExpired'])->name('placement.jobs.close-expired');

    // Placement Drives
    Route::get('/placement-officer/drives', [PlacementDriveController::class, 'index'])->name('placement.drives.index');
    Route::get('/placement-officer/drives/create', [PlacementDriveController::class, 'create'])->name('placement.drives.create');
    Route::post('/placement-officer/drives', [PlacementDriveController::class, 'store'])->name('placement.drives.store');
    Route::get('/placement-officer/drives/{drive}', [PlacementDriveController::class, 'show'])->name('placement.drives.show');
    Route::get('/placement-officer/drives/{drive}/edit', [PlacementDriveController::class, 'edit'])->name('placement.drives.edit');
    Route::put('/placement-officer/drives/{drive}', [PlacementDriveController::class, 'update'])->name('placement.drives.update');
    Route::delete('/placement-officer/drives/{drive}', [PlacementDriveController::class, 'destroy'])->name('placement.drives.destroy');
    Route::patch('/placement-officer/drive-registrations/{registration}', [PlacementDriveController::class, 'updateRegistration'])->name('placement.drives.registrations.update');

    // Applications, Interviews & Offers Monitoring
    Route::get('/placement-officer/applications', [OfficerApplicationController::class, 'index'])->name('placement.applications.index');
    Route::get('/placement-officer/interviews', [OfficerApplicationController::class, 'interviews'])->name('placement.interviews.index');
    Route::get('/placement-officer/offers', [OfficerApplicationController::class, 'offers'])->name('placement.offers.index');

    // Announcements
    Route::get('/placement-officer/announcements', [OfficerAnnouncementController::class, 'index'])->name('placement.announcements.index');
    Route::post('/placement-officer/announcements', [OfficerAnnouncementController::class, 'store'])->name('placement.announcements.store');
    Route::delete('/placement-officer/announcements/{announcement}', [OfficerAnnouncementController::class, 'destroy'])->name('placement.announcements.destroy');

    // Reports & Exports
    Route::get('/placement-officer/reports', [OfficerReportController::class, 'index'])->name('placement.reports.index');
    Route::get('/placement-officer/reports/export-csv', [OfficerReportController::class, 'exportCsv'])->name('placement.reports.csv');
    Route::get('/placement-officer/reports/export-excel', [OfficerReportController::class, 'exportExcel'])->name('placement.reports.excel');
    Route::get('/placement-officer/reports/print', [OfficerReportController::class, 'printReport'])->name('placement.reports.print');
});

// Super Admin Module Routes
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/dashboard/admin', AdminDashboardController::class)->name('dashboard.admin');

    // User Management
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::patch('/admin/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('admin.users.status');
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    // Role Management
    Route::get('/admin/roles', [AdminRoleController::class, 'index'])->name('admin.roles.index');
    Route::post('/admin/roles', [AdminRoleController::class, 'store'])->name('admin.roles.store');
    Route::put('/admin/roles/{role}', [AdminRoleController::class, 'update'])->name('admin.roles.update');
    Route::delete('/admin/roles/{role}', [AdminRoleController::class, 'destroy'])->name('admin.roles.destroy');

    // Companies, Jobs & Internships
    Route::get('/admin/companies', [AdminCompanyController::class, 'index'])->name('admin.companies.index');
    Route::patch('/admin/companies/{company}', [AdminCompanyController::class, 'update'])->name('admin.companies.update');
    Route::get('/admin/jobs', [AdminCompanyController::class, 'jobs'])->name('admin.jobs.index');
    Route::get('/admin/internships', [AdminCompanyController::class, 'internships'])->name('admin.internships.index');

    // System & Master Data
    Route::get('/admin/system', [AdminSystemController::class, 'index'])->name('admin.system.index');
    Route::post('/admin/system/settings', [AdminSystemController::class, 'updateSettings'])->name('admin.system.settings');
    Route::post('/admin/system/departments', [AdminSystemController::class, 'storeDepartment'])->name('admin.system.departments.store');
    Route::delete('/admin/system/departments/{department}', [AdminSystemController::class, 'destroyDepartment'])->name('admin.system.departments.destroy');
    Route::post('/admin/system/courses', [AdminSystemController::class, 'storeCourse'])->name('admin.system.courses.store');
    Route::delete('/admin/system/courses/{course}', [AdminSystemController::class, 'destroyCourse'])->name('admin.system.courses.destroy');
    Route::post('/admin/system/academic-years', [AdminSystemController::class, 'storeAcademicYear'])->name('admin.system.years.store');
    Route::patch('/admin/system/academic-years/{academicYear}/current', [AdminSystemController::class, 'setCurrentAcademicYear'])->name('admin.system.years.current');
    Route::delete('/admin/system/academic-years/{academicYear}', [AdminSystemController::class, 'destroyAcademicYear'])->name('admin.system.years.destroy');
    Route::post('/admin/system/categories', [AdminSystemController::class, 'storeCategory'])->name('admin.system.categories.store');
    Route::delete('/admin/system/categories/{jobCategory}', [AdminSystemController::class, 'destroyCategory'])->name('admin.system.categories.destroy');

    // Activity Logs & Reports
    Route::get('/admin/logs', [AdminReportAndLogController::class, 'logs'])->name('admin.logs.index');
    Route::get('/admin/reports', [AdminReportAndLogController::class, 'reports'])->name('admin.reports.index');
    Route::get('/admin/reports/export-csv', [AdminReportAndLogController::class, 'exportCsv'])->name('admin.reports.csv');
});
