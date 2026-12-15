<?php

namespace App\Http\Controllers\PlacementOfficer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\Interview;
use App\Models\Offer;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applications = Application::with(['studentProfile.user', 'job.company', 'interviews', 'offer'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('company_id'), fn ($q) => $q->whereHas('job', fn ($jq) => $jq->where('company_id', $request->company_id)))
            ->when($request->filled('department'), fn ($q) => $q->whereHas('studentProfile', fn ($sp) => $sp->where('department', 'like', '%' . $request->department . '%')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->whereHas('studentProfile.user', fn ($u) => $u->where('name', 'like', $term)->orWhere('email', 'like', $term))
                    ->orWhereHas('job', fn ($j) => $j->where('title', 'like', $term));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $companies = Company::orderBy('name')->get();

        return view('dashboards.placement-officer.applications', compact('applications', 'companies'));
    }

    public function interviews(Request $request)
    {
        $interviews = Interview::with(['application.studentProfile.user', 'application.job.company', 'feedback'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('result'), fn ($q) => $q->where('result', $request->result))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->whereHas('application.studentProfile.user', fn ($u) => $u->where('name', 'like', $term))
                    ->orWhereHas('application.job.company', fn ($c) => $c->where('name', 'like', $term));
            })
            ->orderByDesc('scheduled_at')
            ->paginate(15)
            ->withQueryString();

        return view('dashboards.placement-officer.interviews', compact('interviews'));
    }

    public function offers(Request $request)
    {
        $offers = Offer::with(['studentProfile.user', 'company', 'application.job'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('company_id'), fn ($q) => $q->where('company_id', $request->company_id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->whereHas('studentProfile.user', fn ($u) => $u->where('name', 'like', $term))
                    ->orWhere('job_title', 'like', $term);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $companies = Company::where('verification_status', 'approved')->orderBy('name')->get();

        return view('dashboards.placement-officer.offers', compact('offers', 'companies'));
    }
}
