@extends('layouts.app')

@section('title', 'My Interviews')
@section('page-title', 'Scheduled Interviews & Results')

@section('content')
<div class="space-y-4">
    @if($interviews->isEmpty())
        <x-empty-state title="No interviews scheduled yet" description="When recruiters schedule interviews for your applications, date, time, meeting links, and results will appear here." />
    @else
        @foreach($interviews as $interview)
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-lg font-bold text-slate-900">{{ $interview->application->job->title }} &mdash; {{ $interview->round_name }}</h3>
                            <x-status-badge :status="$interview->status" />
                            <x-status-badge :status="$interview->result" />
                        </div>
                        <p class="text-sm font-medium text-blue-600 mt-0.5">{{ $interview->application->job->company->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-slate-900">{{ $interview->scheduled_at->format('d M Y, h:i A') }}</p>
                        <p class="text-xs text-slate-500">{{ \App\Models\Interview::TYPES[$interview->interview_type] ?? ucfirst($interview->interview_type) }} ({{ $interview->duration_minutes }} mins)</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-slate-50 rounded-lg p-3.5">
                    @if($interview->meeting_link)
                        <div>
                            <span class="font-semibold text-slate-700">Meeting Link:</span>
                            <a href="{{ $interview->meeting_link }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline break-all">{{ $interview->meeting_link }}</a>
                        </div>
                    @endif
                    @if($interview->location)
                        <div>
                            <span class="font-semibold text-slate-700">Location / Venue:</span>
                            <span class="text-slate-600">{{ $interview->location }}</span>
                        </div>
                    @endif
                    @if($interview->instructions)
                        <div class="sm:col-span-2">
                            <span class="font-semibold text-slate-700">Instructions:</span>
                            <span class="text-slate-600">{{ $interview->instructions }}</span>
                        </div>
                    @endif
                </div>

                @if($interview->feedback)
                    <div class="rounded-lg border border-blue-100 bg-blue-50/50 p-3.5 text-xs space-y-1">
                        <p class="font-bold text-blue-900">Interview Evaluation &amp; Feedback</p>
                        <p class="text-slate-700">{{ $interview->feedback->comments }}</p>
                        @if($interview->feedback->overall_rating)
                            <p class="text-slate-600">Overall Rating: {{ $interview->feedback->overall_rating }}/5 &bull; Recommendation: {{ ucwords(str_replace('_', ' ', $interview->feedback->recommendation ?? 'N/A')) }}</p>
                        @endif
                    </div>
                @endif
            </div>
        @endforeach
        <div>{{ $interviews->links() }}</div>
    @endif
</div>
@endsection
