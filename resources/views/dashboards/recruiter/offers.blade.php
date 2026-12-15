@extends('layouts.app')

@section('title', 'Offers')
@section('page-title', 'Placement Offer Management')

@section('content')
<div class="space-y-6">
    @if($offers->isEmpty())
        <x-empty-state title="No offers issued yet" description="Review shortlisted/selected candidates and issue an offer from their application page." />
    @else
        <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Candidate</th>
                        <th class="px-5 py-3">Role</th>
                        <th class="px-5 py-3">Package</th>
                        <th class="px-5 py-3">Joining Date</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($offers as $offer)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $offer->studentProfile->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $offer->studentProfile->user->email }}</p>
                            </td>
                            <td class="px-5 py-4 font-medium">{{ $offer->job_title }}</td>
                            <td class="px-5 py-4 font-semibold text-emerald-700">&#8377;{{ number_format((float)$offer->salary_package, 2) }}</td>
                            <td class="px-5 py-4 text-xs text-slate-600">{{ $offer->joining_date->format('d M Y') }}</td>
                            <td class="px-5 py-4"><x-status-badge :status="$offer->status" /></td>
                            <td class="px-5 py-4 text-right">
                                @if($offer->status === 'pending')
                                    <form method="POST" action="{{ route('recruiter.offers.withdraw', $offer) }}" onsubmit="return confirm('Withdraw this offer?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold border border-rose-200 cursor-pointer">
                                            Withdraw
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">{{ $offer->responded_at?->format('d M Y') ?? '—' }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $offers->links() }}</div>
    @endif
</div>
@endsection
