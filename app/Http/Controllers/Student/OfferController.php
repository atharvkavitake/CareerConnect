<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\CareerConnectNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $profile = StudentProfile::firstOrCreate(['user_id' => $request->user()->id]);

        $offers = Offer::with(['company', 'application.job'])
            ->where('student_profile_id', $profile->id)
            ->latest()
            ->paginate(10);

        return view('dashboards.student.offers', compact('offers'));
    }

    public function respond(Request $request, Offer $offer)
    {
        Gate::authorize('respond', $offer);

        $validated = $request->validate([
            'decision' => ['required', 'in:accepted,rejected'],
            'student_response_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($offer, $validated) {
            $offer->update([
                'status' => $validated['decision'],
                'student_response_note' => $validated['student_response_note'] ?? null,
                'responded_at' => now(),
            ]);

            if ($validated['decision'] === 'accepted') {
                $offer->studentProfile->update(['placement_status' => 'placed']);
                $offer->application->update(['status' => 'offered']);
            }
        });

        $decisionText = $validated['decision'] === 'accepted' ? 'accepted' : 'declined';
        $studentName = $request->user()->name;

        if ($offer->issuer) {
            $offer->issuer->notify(new CareerConnectNotification(
                "Offer {$decisionText}",
                "{$studentName} has {$decisionText} the offer for {$offer->job_title}.",
                'offer',
                route('recruiter.offers.index')
            ));
        }

        $officers = User::whereHas('role', fn ($q) => $q->where('slug', 'placement_officer'))
            ->where('status', 'active')
            ->get();

        foreach ($officers as $officer) {
            $officer->notify(new CareerConnectNotification(
                "Student Offer Response",
                "{$studentName} {$decisionText} an offer from {$offer->company->name} ({$offer->job_title}).",
                'offer',
                route('placement.applications.index')
            ));
        }

        ActivityLogger::log(
            "offer.{$validated['decision']}",
            "{$studentName} {$decisionText} offer #{$offer->id} from {$offer->company->name}.",
            $offer
        );

        return back()->with('success', "You have {$decisionText} the placement offer.");
    }
}
