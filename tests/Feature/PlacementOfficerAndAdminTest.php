<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlacementOfficerAndAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $officer;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $officerRole = Role::where('slug', 'placement_officer')->firstOrFail();
        $adminRole = Role::where('slug', 'super_admin')->firstOrFail();

        $this->officer = User::factory()->create();
        $this->officer->role()->associate($officerRole);
        $this->officer->save();

        $this->admin = User::factory()->create();
        $this->admin->role()->associate($adminRole);
        $this->admin->save();
    }

    public function test_placement_officer_can_manage_students_companies_drives_and_reports(): void
    {
        $studentRole = Role::where('slug', 'student')->firstOrFail();
        $stuUser = User::factory()->create();
        $stuUser->role()->associate($studentRole);
        $stuUser->save();

        $profile = StudentProfile::create([
            'user_id' => $stuUser->id,
            'department' => 'Computer Engineering',
            'graduation_year' => 2026,
            'cgpa' => 8.2,
        ]);

        // Update eligibility
        $this->actingAs($this->officer)
            ->patch(route('placement.students.eligibility', $profile), [
                'is_placement_eligible' => 0,
                'placement_status' => 'opted_out',
                'active_backlogs' => 1,
                'eligibility_remarks' => 'Higher studies opt-out',
            ])
            ->assertSessionHas('success');

        $this->assertFalse($profile->fresh()->is_placement_eligible);

        // Verify company
        $company = Company::create([
            'name' => 'VerifyMe Tech',
            'email' => 'verify@tech.test',
            'verification_status' => 'pending',
        ]);

        $this->actingAs($this->officer)
            ->patch(route('placement.companies.update', $company), [
                'action' => 'approve',
                'verification_remarks' => 'Verified documents',
            ])
            ->assertRedirect(route('placement.companies.index'));

        $this->assertSame('approved', $company->fresh()->verification_status);

        // Create Placement Drive
        $this->actingAs($this->officer)
            ->post(route('placement.drives.store'), [
                'title' => 'Mega Drive 2026',
                'drive_date' => now()->addDays(15)->toDateString(),
                'mode' => 'hybrid',
                'status' => 'upcoming',
                'company_ids' => [$company->id],
            ])
            ->assertRedirect(route('placement.drives.index'));

        $this->assertDatabaseHas('placement_drives', ['title' => 'Mega Drive 2026']);

        // View & Export Reports
        $this->actingAs($this->officer)->get(route('placement.reports.index'))->assertOk();
        $this->actingAs($this->officer)->get(route('placement.reports.csv'))->assertOk();
        $this->actingAs($this->officer)->get(route('placement.reports.excel'))->assertOk();
        $this->actingAs($this->officer)->get(route('placement.reports.print'))->assertOk();
    }

    public function test_super_admin_can_manage_users_roles_system_data_and_safeguards(): void
    {
        $officerRole = Role::where('slug', 'placement_officer')->firstOrFail();

        // Admin creates a Placement Officer account
        $this->actingAs($this->admin)
            ->post(route('admin.users.store'), [
                'name' => 'New Officer',
                'email' => 'newofficer@college.test',
                'password' => 'OfficerPass123!',
                'password_confirmation' => 'OfficerPass123!',
                'role_id' => $officerRole->id,
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'newofficer@college.test')->firstOrFail();
        $this->assertSame('placement_officer', $created->role->slug);

        // Admin cannot delete themselves
        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $this->admin))
            ->assertSessionHasErrors('user');

        // Admin creates a custom role, assigns it, cannot delete while assigned
        $this->actingAs($this->admin)
            ->post(route('admin.roles.store'), [
                'name' => 'Department Coordinator',
                'description' => 'Assists placement cell',
                'permissions' => ['view_reports'],
            ])
            ->assertSessionHas('success');

        $customRole = Role::where('slug', 'department_coordinator')->firstOrFail();
        $created->role()->associate($customRole);
        $created->save();

        $this->actingAs($this->admin)
            ->delete(route('admin.roles.destroy', $customRole))
            ->assertSessionHasErrors('role');

        // Admin can add department & course
        $this->actingAs($this->admin)
            ->post(route('admin.system.departments.store'), ['name' => 'Data Science', 'code' => 'DS'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('departments', ['code' => 'DS']);

        // Admin can view logs and reports
        $this->actingAs($this->admin)->get(route('admin.logs.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.reports.index'))->assertOk();
    }
}
