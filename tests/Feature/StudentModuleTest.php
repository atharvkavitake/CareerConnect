<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\EligibilityCriteria;
use App\Models\Job;
use App\Models\Offer;
use App\Models\PlacementDrive;
use App\Models\Resume;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, SkillSeeder::class]);

        $studentRole = Role::where('slug', 'student')->firstOrFail();
        $this->student = User::factory()->create();
        $this->student->role()->associate($studentRole);
        $this->student->save();

        StudentProfile::create([
            'user_id' => $this->student->id,
            'department' => 'Computer Engineering',
            'graduation_year' => 2026,
            'cgpa' => 8.5,
            'active_backlogs' => 0,
            'is_placement_eligible' => true,
        ]);
    }

    public function test_student_can_update_profile_and_manage_education_records(): void
    {
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => 'Updated Student Name',
                'phone' => '9876543210',
                'city' => 'Pune',
                'department' => 'Computer Engineering',
                'course' => 'B.Tech',
                'enrollment_number' => 'CE2026100',
                'graduation_year' => 2026,
                'cgpa' => 8.75,
                'active_backlogs' => 0,
            ])
            ->assertRedirect(route('student.profile.edit'));

        $this->assertSame('Updated Student Name', $this->student->fresh()->name);
        $this->assertSame('CE2026100', $this->student->studentProfile->fresh()->enrollment_number);

        $this->actingAs($this->student)
            ->post(route('student.education.store'), [
                'institution_name' => 'Pune Institute of Tech',
                'degree' => 'B.Tech',
                'department' => 'Computer Engineering',
                'passing_year' => 2026,
                'score_type' => 'CGPA',
                'score_value' => 8.75,
            ])
            ->assertRedirect(route('student.education.index'));

        $this->assertDatabaseHas('education_records', [
            'student_profile_id' => $this->student->studentProfile->id,
            'institution_name' => 'Pune Institute of Tech',
        ]);
    }

    public function test_student_can_upload_preview_download_and_delete_resume(): void
    {
        Storage::fake('local');

        $file = UploadedFile::fake()->create('my_resume.pdf', 200, 'application/pdf');

        $this->actingAs($this->student)
            ->post(route('student.resume.update'), ['resume' => $file])
            ->assertRedirect(route('student.resume.edit'));

        $resume = $this->student->studentProfile->fresh()->resume;
        $this->assertNotNull($resume);
        Storage::disk('local')->assertExists($resume->file_path);

        $this->actingAs($this->student)->get(route('student.resume.download'))->assertOk();
        $this->actingAs($this->student)->get(route('student.resume.preview'))->assertOk();

        $this->actingAs($this->student)
            ->delete(route('student.resume.destroy'))
            ->assertRedirect(route('student.resume.edit'));

        $this->assertNull($this->student->studentProfile->fresh()->resume);
    }

    public function test_student_can_apply_for_job_and_duplicate_application_is_prevented(): void
    {
        Storage::fake('local');
        $pdf = UploadedFile::fake()->create('cv.pdf', 150, 'application/pdf');
        $path = $pdf->store('resumes', 'local');

        Resume::create([
            'student_profile_id' => $this->student->studentProfile->id,
            'file_path' => $path,
            'original_name' => 'cv.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 150,
        ]);

        $recruiterRole = Role::where('slug', 'recruiter')->firstOrFail();
        $company = Company::create([
            'name' => 'CloudTech',
            'email' => 'hr@cloudtech.test',
            'verification_status' => 'approved',
        ]);
        $recruiter = User::factory()->create();
        $recruiter->role()->associate($recruiterRole);
        $recruiter->company()->associate($company);
        $recruiter->save();

        $job = Job::create([
            'company_id' => $company->id,
            'posted_by' => $recruiter->id,
            'title' => 'Backend Engineer',
            'employment_type' => 'full_time',
            'description' => 'Build APIs.',
            'openings' => 2,
            'status' => 'published',
            'moderation_status' => 'approved',
            'published_at' => now(),
        ]);

        EligibilityCriteria::create([
            'job_post_id' => $job->id,
            'min_cgpa' => 7.0,
            'max_backlogs' => 0,
        ]);

        // First application succeeds
        $this->actingAs($this->student)
            ->post(route('student.jobs.apply', $job), ['cover_letter' => 'Excited to apply!'])
            ->assertRedirect(route('student.applications.index'));

        $this->assertDatabaseCount('applications', 1);

        // Duplicate application prevented
        $this->actingAs($this->student)
            ->post(route('student.jobs.apply', $job), ['cover_letter' => 'Again'])
            ->assertSessionHasErrors('application');

        $this->assertDatabaseCount('applications', 1);
    }

    public function test_student_can_register_for_drive_and_accept_offer(): void
    {
        $officerRole = Role::where('slug', 'placement_officer')->firstOrFail();
        $officer = User::factory()->create();
        $officer->role()->associate($officerRole);
        $officer->save();

        $drive = PlacementDrive::create([
            'created_by' => $officer->id,
            'title' => 'Spring Campus Drive',
            'drive_date' => now()->addDays(10)->toDateString(),
            'mode' => 'onsite',
            'min_cgpa' => 7.0,
            'status' => 'upcoming',
        ]);

        $this->actingAs($this->student)
            ->post(route('student.drives.register', $drive))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('drive_registrations', [
            'placement_drive_id' => $drive->id,
            'student_profile_id' => $this->student->studentProfile->id,
        ]);

        $company = Company::create([
            'name' => 'FinCorp',
            'email' => 'jobs@fincorp.test',
            'verification_status' => 'approved',
        ]);
        $recruiter = User::factory()->create();
        $job = Job::create([
            'company_id' => $company->id,
            'posted_by' => $recruiter->id,
            'title' => 'Analyst',
            'employment_type' => 'full_time',
            'description' => 'Analyze data.',
            'openings' => 1,
            'status' => 'published',
        ]);
        $application = Application::create([
            'job_post_id' => $job->id,
            'student_profile_id' => $this->student->studentProfile->id,
            'status' => 'selected',
        ]);
        $offer = Offer::create([
            'application_id' => $application->id,
            'issued_by' => $recruiter->id,
            'company_id' => $company->id,
            'student_profile_id' => $this->student->studentProfile->id,
            'job_title' => 'Analyst',
            'salary_package' => 800000,
            'joining_date' => now()->addMonths(2)->toDateString(),
            'status' => 'pending',
        ]);

        $this->actingAs($this->student)
            ->post(route('student.offers.respond', $offer), ['decision' => 'accepted'])
            ->assertSessionHas('success');

        $this->assertSame('accepted', $offer->fresh()->status);
        $this->assertSame('placed', $this->student->studentProfile->fresh()->placement_status);
    }
}
