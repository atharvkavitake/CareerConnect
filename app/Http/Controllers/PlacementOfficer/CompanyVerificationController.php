<?php

namespace App\Http\Controllers\PlacementOfficer;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class CompanyVerificationController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->role?->slug === 'placement_officer',
            403
        );

        $companies = Company::with(['users'])
            ->withCount('jobs')
            ->when($request->filled('status'), fn ($q) => $q->where('verification_status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->where('name', 'like', $term)->orWhere('email', 'like', $term);
            })
            ->orderByRaw("CASE WHEN verification_status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboards.placement-officer.companies', compact('companies'));
    }

    public function update(Request $request, Company $company)
    {
        abort_unless(
            auth()->user()->role?->slug === 'placement_officer',
            403
        );

        $validated = $request->validate([
            'action' => ['nullable', 'in:approve,reject,suspend,unsuspend'],
            'verification_status' => ['nullable', 'in:approved,rejected'],
            'verification_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $action = $validated['action'] ?? null;

        if ($action === 'suspend') {
            $company->update([
                'is_suspended' => true,
                'verification_remarks' => $validated['verification_remarks'] ?? $company->verification_remarks,
            ]);
            $msg = 'Company suspended.';
        } elseif ($action === 'unsuspend') {
            $company->update(['is_suspended' => false]);
            $msg = 'Company suspension lifted.';
        } else {
            $status = $validated['verification_status'] ?? ($action === 'approve' ? 'approved' : 'rejected');
            $company->update([
                'verification_status' => $status,
                'verification_remarks' => $validated['verification_remarks'] ?? null,
            ]);
            $msg = 'Company verification status updated to ' . ucfirst($status) . '.';
        }

        foreach ($company->users as $recruiter) {
            $recruiter->notify(new CareerConnectNotification(
                'Company Account Status Updated',
                "{$company->name}: {$msg}",
                'verification',
                route('recruiter.company.edit')
            ));
        }

        ActivityLogger::log('company.moderated', "{$company->name}: {$msg}", $company);

        return redirect()
            ->route('placement.companies.index')
            ->with('success', $msg);
    }
}
