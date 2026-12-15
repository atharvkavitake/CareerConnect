<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_student_can_register_and_cannot_supply_elevated_role(): void
    {
        $adminRole = Role::where('slug', 'super_admin')->firstOrFail();

        $response = $this->post('/register', [
            'name' => 'Test Student',
            'email' => 'student1@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role_id' => $adminRole->id,
            'role' => 'super_admin',
        ]);

        $response->assertRedirect(route('dashboard.student'));
        $this->assertAuthenticated();

        $user = User::where('email', 'student1@example.com')->firstOrFail();
        $this->assertSame('student', $user->role->slug);
        $this->assertNotNull($user->studentProfile);
    }

    public function test_recruiter_can_register_with_pending_company(): void
    {
        $response = $this->post('/register/recruiter', [
            'name' => 'Jane Recruiter',
            'email' => 'jane@acme.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'company_name' => 'Acme Corp',
            'company_email' => 'hr@acme.test',
            'industry' => 'Software',
        ]);

        $response->assertRedirect(route('dashboard.recruiter'));
        $this->assertAuthenticated();

        $user = User::where('email', 'jane@acme.test')->firstOrFail();
        $this->assertSame('recruiter', $user->role->slug);
        $this->assertSame('pending', $user->company->verification_status);
    }

    public function test_login_redirects_each_role_to_correct_dashboard(): void
    {
        $map = [
            'student' => '/dashboard/student',
            'recruiter' => '/dashboard/recruiter',
            'placement_officer' => '/dashboard/placement-officer',
            'super_admin' => '/dashboard/admin',
        ];

        foreach ($map as $slug => $expectedUrl) {
            $role = Role::where('slug', $slug)->firstOrFail();
            $user = User::factory()->create(['password' => Hash::make('Secret123!')]);
            $user->role()->associate($role);
            $user->save();

            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'Secret123!',
            ]);

            $response->assertRedirect($expectedUrl);
            $this->post('/logout')->assertRedirect('/');
            $this->assertGuest();
        }
    }

    public function test_invalid_credentials_fail_login(): void
    {
        $role = Role::where('slug', 'student')->firstOrFail();
        $user = User::factory()->create(['password' => Hash::make('Correct123!')]);
        $user->role()->associate($role);
        $user->save();

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'WrongPass!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_suspended_user_cannot_login(): void
    {
        $role = Role::where('slug', 'student')->firstOrFail();
        $user = User::factory()->create([
            'password' => Hash::make('Secret123!'),
            'status' => 'suspended',
        ]);
        $user->role()->associate($role);
        $user->save();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Secret123!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_password_reset_works(): void
    {
        $role = Role::where('slug', 'student')->firstOrFail();
        $user = User::factory()->create(['password' => Hash::make('OldPass123!')]);
        $user->role()->associate($role);
        $user->save();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status');

        $token = Password::createToken($user);

        $response = $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPass123!',
            'password_confirmation' => 'NewPass123!',
        ]);

        $response->assertRedirect('/login');
        $this->assertTrue(Hash::check('NewPass123!', $user->fresh()->password));
    }

    public function test_role_based_access_control_prevents_unauthorized_dashboard_access(): void
    {
        $studentRole = Role::where('slug', 'student')->firstOrFail();
        $recruiterRole = Role::where('slug', 'recruiter')->firstOrFail();
        $officerRole = Role::where('slug', 'placement_officer')->firstOrFail();

        $student = User::factory()->create();
        $student->role()->associate($studentRole);
        $student->save();

        $recruiter = User::factory()->create();
        $recruiter->role()->associate($recruiterRole);
        $recruiter->save();

        $officer = User::factory()->create();
        $officer->role()->associate($officerRole);
        $officer->save();

        // Unauthenticated users are redirected to login
        $this->get('/dashboard/student')->assertRedirect('/login');
        $this->get('/dashboard/admin')->assertRedirect('/login');

        // Student cannot access recruiter, officer, or admin dashboards
        $this->actingAs($student)->get('/dashboard/recruiter')->assertForbidden();
        $this->actingAs($student)->get('/dashboard/placement-officer')->assertForbidden();
        $this->actingAs($student)->get('/dashboard/admin')->assertForbidden();

        // Recruiter cannot access admin or student dashboards
        $this->actingAs($recruiter)->get('/dashboard/admin')->assertForbidden();
        $this->actingAs($recruiter)->get('/dashboard/student')->assertForbidden();

        // Placement officer cannot access Super Admin functions
        $this->actingAs($officer)->get('/dashboard/admin')->assertForbidden();
        $this->actingAs($officer)->get('/admin/users')->assertForbidden();
    }
}
