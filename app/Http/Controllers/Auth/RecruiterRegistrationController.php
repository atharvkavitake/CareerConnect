<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RecruiterRegistrationController extends Controller
{
    public function create()
    {
        return view('auth.register-recruiter');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'company_name' => ['required', 'string', 'max:255'],
            'company_email' => ['required', 'email', 'max:255', 'unique:companies,email'],
            'industry' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        $recruiterRole = Role::where('slug', 'recruiter')->firstOrFail();

        [$user, $company] = DB::transaction(function () use ($validated, $recruiterRole) {
            $company = Company::create([
                'name' => $validated['company_name'],
                'email' => $validated['company_email'],
                'phone' => $validated['phone'] ?? null,
                'industry' => $validated['industry'] ?? null,
                'website' => $validated['website'] ?? null,
                'city' => $validated['city'] ?? null,
                'verification_status' => 'pending',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
                'status' => 'active',
            ]);

            // Assign Recruiter role securely (never from request)
            $user->role()->associate($recruiterRole);
            $user->company()->associate($company);
            $user->save();

            return [$user, $company];
        });

        // Notify Placement Officers & Super Admins about pending company verification
        $reviewers = User::whereHas('role', fn ($q) => $q->whereIn('slug', ['placement_officer', 'super_admin']))
            ->where('status', 'active')
            ->get();

        foreach ($reviewers as $reviewer) {
            $reviewer->notify(new CareerConnectNotification(
                'New Company Verification Request',
                "{$company->name} registered by {$user->name} is awaiting verification.",
                'verification',
                $reviewer->hasRole('super_admin') ? route('admin.companies.index') : route('placement.companies.index')
            ));
        }

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLogger::log(
            'auth.recruiter_registered',
            "New recruiter registered: {$user->name} for company {$company->name}.",
            $company,
            ['user_id' => $user->id],
            $user->id,
            $request
        );

        return redirect()->route('dashboard.recruiter')
            ->with('success', 'Recruiter account created! Your company profile is pending verification by the Placement Office before posting jobs.');
    }
}
