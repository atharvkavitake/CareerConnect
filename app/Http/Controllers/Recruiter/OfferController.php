<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Offer;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $company = $request->user()->company;
        if (! $company) {
            return redirect()->route('recruiter.company.edit');
        }

        $offers = Offer::with(['studentProfile.user', 'application.job'])
            ->where('company_id', $company->id)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboards.recruiter.offers', compact('offers', 'company'));
    }

    public function store(Request $request, Application $application)
    {
        Gate::authorize('updateStatus', $application);

        $validated = $request->validate([
            'job_title' => ['required', 'string', 'max:255'],
            'salary_package' => ['required', 'numeric', 'min:0'],
            'joining_date' => ['required', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:today'],
            'location' => ['nullable', 'string', 'max:255'],
            'terms' => ['nullable', 'string', 'max:3000'],
        ]);

        $offer = DB::transaction(function () use ($application, $validated, $request) {
            $offer = Offer::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'issued_by' => $request->user()->id,
                    'company_id' => $application->job->company_id,
                    'student_profile_id' => $application->student_profile_id,
                    'job_title' => $validated['job_title'],
                    'salary_package' => $validated['salary_package'],
                    'joining_date' => $validated['joining_date'],
                    'expiry_date' => $validated['expiry_date'] ?? null,
                    'location' => $validated['location'] ?? $application->job->location,
                    'terms' => $validated['terms'] ?? null,
                    'status' => 'pending',
                ]
            );

            $application->update([
                'status' => 'offered',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            return $offer;
        });

        $studentUser = $application->studentProfile?->user;
        if ($studentUser) {
            $studentUser->notify(new CareerConnectNotification(
                'New Placement Offer Received!',
                "{$application->job->company->name} has sent you an offer for {$offer->job_title}.",
                'offer',
                route('student.offers.index')
            ));
        }

        ActivityLogger::log('offer.issued', "Issued offer #{$offer->id} to student profile #{$application->student_profile_id}.", $offer);

        return back()->with('success', 'Offer letter details sent to candidate!');
    }

    public function withdraw(Request $request, Offer $offer)
    {
        abort_unless($request->user()->company_id === $offer->company_id, 403);

        if ($offer->status !== 'pending') {
            return back()->withErrors(['offer' => 'Only pending offers can be withdrawn.']);
        }

        $offer->update(['status' => 'withdrawn']);
        ActivityLogger::log('offer.withdrawn', "Withdrew offer #{$offer->id}.", $offer);

        return back()->with('success', 'Offer withdrawn.');
    }
}
