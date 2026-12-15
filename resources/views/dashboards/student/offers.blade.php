@extends('layouts.app')

@section('title', 'Placement Offers')
@section('page-title', 'Placement Offers')

@section('content')
<div class="space-y-4">
    @if($offers->isEmpty())
        <x-empty-state title="No placement offers yet" description="Offers issued by recruiters after selection will appear here for your acceptance." />
    @else
        @foreach($offers as $offer)
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-xl font-bold text-slate-900">{{ $offer->job_title }}</h3>
                            <x-status-badge :status="$offer->status" />
                        </div>
                        <p class="text-sm font-semibold text-blue-600 mt-0.5">{{ $offer->company->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-extrabold text-emerald-700">&#8377;{{ number_format((float)$offer->salary_package, 2) }} / year</p>
                        <p class="text-xs text-slate-500">Joining Date: {{ $offer->joining_date->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs bg-slate-50 rounded-lg p-3.5">
                    <div><strong>Location:</strong> {{ $offer->location ?? 'As per offer terms' }}</div>
                    <div><strong>Offer Expiry:</strong> {{ $offer->expiry_date?->format('d M Y') ?? 'No expiry specified' }}</div>
                    <div><strong>Issued On:</strong> {{ $offer->created_at->format('d M Y') }}</div>
                    @if($offer->terms)
                        <div class="sm:col-span-3"><strong>Offer Terms:</strong> {{ $offer->terms }}</div>
                    @endif
                </div>

                @if($offer->status === 'pending' && !$offer->isExpired())
                    <form method="POST" action="{{ route('student.offers.respond', $offer) }}" class="space-y-3 pt-2 border-t border-slate-100">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Response Note (Optional)</label>
                            <input type="text" name="student_response_note" placeholder="Any message for the recruiter..."
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="submit" name="decision" value="accepted" onclick="return confirm('Accept this placement offer?')"
                                    class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
                                Accept Offer
                            </button>
                            <button type="submit" name="decision" value="rejected" onclick="return confirm('Decline this placement offer?')"
                                    class="px-5 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">
                                Decline Offer
                            </button>
                        </div>
                    </form>
                @elseif($offer->student_response_note)
                    <p class="text-xs text-slate-600"><strong>Your Response Note:</strong> {{ $offer->student_response_note }}</p>
                @endif
            </div>
        @endforeach
        <div>{{ $offers->links() }}</div>
    @endif
</div>
@endsection
