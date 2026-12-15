<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Interview;
use App\Models\Job;
use App\Models\Resume;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecruiterModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $recruiterA;
    private User $recruiterB;
    private Company $companyA;
    private Company $companyB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $recruiterRole = Role::where('slug', 'recruiter')->firstOrFail();

        $this->companyA = Company::create([
            'name' => 'Alpha Corp',
            'email' => 'alpha@corp.test',
            'verification_status' => 'approved',
        ]);
        $this->recruiterA = User::factory()->create();
        $this->recruiterA->role()->associate($recruiterRole);
        $this->recruiterA->company()->associate($this->companyA);
        $this->recruiterA->save();

        $this->companyB = Company::create([
            'name' => 'Beta Corp',
            'email' => 'beta@corp.test',
            'verification_status' => 'approved',
        ]);
        $this->recruiterB = User::factory()->create();
        $this->recruiterB->role()->associate($recruiterRole);
        $this->recruiterB->company()->associate($this->companyB);
        $this->recruiterB->save();
    }

    public function test_recruiter_can_create_edit_and_prevent_cross_company_idor(): void
    {
        $this->actingAs($this->recruiterA)
            ->post(route('recruiter.jobs.store'), [
                'title' => 'Laravel Engineer',
                'employment_type' => 'full_time',
                'work_mode' => 'remote',
                'location' => 'Pune',
                'description' => 'Develop Laravel systems.',
                'openings' => 3,
                'action' => 'publish',
            ])
            ->assertRedirect(route('recruiter.jobs.index'));

        $job = Job::where('title', 'Laravel Engineer')->firstOrFail();
        $this->assertSame('published', $job->status);

        // Recruiter A can edit
        $this->actingAs($this->recruiterA)
            ->put(route('recruiter.jobs.update', $job), [
                'title' => 'Senior Laravel Engineer',
                'employment_type' => 'full_time',
                'description' => 'Updated description.',
                'openings' => 2,
            ])
            ->assertRedirect(route('recruiter.jobs.index'));

        $this->assertSame('Senior Laravel Engineer', $job->fresh()->title);

        // Recruiter B cannot edit or delete Recruiter A's job (IDOR check)
        $this->actingAs($this->recruiterB)
            ->get(route('recruiter.jobs.edit', $job))
            ->assertForbidden();

        $this->actingAs($this->recruiterB)
            ->delete(route('recruiter.jobs.destroy', $job))
            ->assertForbidden();
    }

    public function test_recruiter_can_manage_applicants_schedule_interviews_and_issue_offers(): void
    {
        Storage::fake('local');
        $pdf = UploadedFile::fake()->create('candidate.pdf', 120, 'application/pdf');
        $path = $pdf->store('resumes', 'local');

        $studentRole = Role::where('slug', 'student')->firstOrFail();
        $student = User::factory()->create();
        $student->role()->associate($studentRole);
        $student->save();

        $profile = StudentProfile::create(['user_id' => $student->id, 'cgpa' => 8.4]);
        $resume = Resume::create([
            'student_profile_id' => $profile->id,
            'file_path' => $path,
            'original_name' => 'candidate.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 120,
        ]);

        $job = Job::create([
            'company_id' => $this->companyA->id,
            'posted_by' => $this->recruiterA->id,
            'title' => 'Software Developer',
            'employment_type' => 'full_time',
            'description' => 'Code things.',
            'openings' => 1,
            'status' => 'published',
        ]);

        $application = Application::create([
            'job_post_id' => $job->id,
            'student_profile_id' => $profile->id,
            'resume_id' => $resume->id,
            'resume_snapshot_path' => $path,
            'resume_snapshot_name' => 'candidate.pdf',
            'status' => 'applied',
        ]);

        // Authorized resume download works for Recruiter A, forbidden for Recruiter B
        $this->actingAs($this->recruiterA)->get(route('recruiter.applications.resume.download', $application))->assertOk();
        $this->actingAs($this->recruiterB)->get(route('recruiter.applications.resume.download', $application))->assertForbidden();

        // Shortlist applicant
        $this->actingAs($this->recruiterA)
            ->patch(route('recruiter.applications.status', $application), ['status' => 'shortlisted'])
            ->assertSessionHas('success');

        $this->assertSame('shortlisted', $application->fresh()->status);

        // Schedule interview
        $this->actingAs($this->recruiterA)
            ->post(route('recruiter.interviews.store', $application), [
                'round_name' => 'Technical Round 1',
                'interview_type' => 'online',
                'scheduled_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'duration_minutes' => 45,
                'meeting_link' => 'https://meet.example.com/abc',
            ])
            ->assertSessionHas('success');

        $interview = Interview::where('application_id', $application->id)->firstOrFail();
        $this->assertSame('interview_scheduled', $application->fresh()->status);

        // Record feedback
        $this->actingAs($this->recruiterA)
            ->post(route('recruiter.interviews.feedback', $interview), [
                'technical_rating' => 5,
                'communication_rating' => 4,
                'overall_rating' => 5,
                'recommendation' => 'strongly_recommend',
                'comments' => 'Strong problem solver.',
                'result' => 'passed',
            ])
            ->assertSessionHas('success');

        $this->assertSame('passed', $interview->fresh()->result);

        // Issue offer
        $this->actingAs($this->recruiterA)
            ->post(route('recruiter.offers.store', $application), [
                'job_title' => 'Software Developer',
                'salary_package' => 950000,
                'joining_date' => now()->addMonth()->toDateString(),
            ])
            ->assertSessionHas('success');

        $this->assertSame('offered', $application->fresh()->status);
        $this->assertDatabaseHas('offers', [
            'application_id' => $application->id,
            'status' => 'pending',
        ]);
    }
}
