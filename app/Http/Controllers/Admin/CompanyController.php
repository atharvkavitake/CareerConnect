<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Job;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $companies = Company::withCount(['users', 'jobs'])
            ->when($request->filled('status'), fn ($q) => $q->where('verification_status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->where('name', 'like', $term)->orWhere('email', 'like', $term);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboards.admin.companies', compact('companies'));
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject,suspend,unsuspend'],
            'verification_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $msg = match ($validated['action']) {
            'approve' => tap('Company verified and approved.', fn () => $company->update([
                'verification_status' => 'approved',
                'verification_remarks' => $validated['verification_remarks'] ?? $company->verification_remarks,
            ])),
            'reject' => tap('Company verification rejected.', fn () => $company->update([
                'verification_status' => 'rejected',
                'verification_remarks' => $validated['verification_remarks'] ?? $company->verification_remarks,
            ])),
            'suspend' => tap('Company suspended.', fn () => $company->update([
                'is_suspended' => true,
                'verification_remarks' => $validated['verification_remarks'] ?? $company->verification_remarks,
            ])),
            'unsuspend' => tap('Company suspension lifted.', fn () => $company->update(['is_suspended' => false])),
        };

        foreach ($company->users as $recruiter) {
            $recruiter->notify(new CareerConnectNotification(
                'Company Status Updated by Admin',
                "{$company->name}: {$msg}",
                'verification',
                route('recruiter.company.edit')
            ));
        }

        ActivityLogger::log('admin.company_updated', "{$company->name}: {$msg}", $company);

        return back()->with('success', $msg);
    }

    public function jobs(Request $request)
    {
        $jobs = Job::with(['company', 'recruiter'])
            ->withCount('applications')
            ->where('employment_type', '!=', 'internship')
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboards.admin.jobs', compact('jobs'));
    }

    public function internships(Request $request)
    {
        $jobs = Job::with(['company', 'recruiter'])
            ->withCount('applications')
            ->where('employment_type', 'internship')
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboards.admin.internships', compact('jobs'));
    }
}
