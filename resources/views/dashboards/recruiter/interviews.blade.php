@extends('layouts.app')

@section('title', 'Interviews')
@section('page-title', 'Interview Management')

@section('content')
<div class="space-y-6">
    @if($interviews->isEmpty())
        <x-empty-state title="No interviews scheduled" description="Open any applicant in Applicant Management to schedule an interview." />
    @else
        <div class="space-y-4">
            @foreach($interviews as $interview)
                <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-base font-bold text-slate-900">
                                    {{ $interview->application->studentProfile->user->name }} &mdash; {{ $interview->round_name }}
                                </h3>
                                <x-status-badge :status="$interview->status" />
                                <x-status-badge :status="$interview->result" />
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $interview->application->job->title }} &bull; {{ $interview->scheduled_at->format('d M Y, h:i A') }}</p>
                        </div>
                        <a href="{{ route('recruiter.applications.show', $interview->application) }}" class="text-xs font-semibold text-blue-600 hover:underline">
                            Open Candidate &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                        <!-- Reschedule / Status -->
                        <form method="POST" action="{{ route('recruiter.interviews.update', $interview) }}" class="space-y-2.5 bg-slate-50 p-4 rounded-xl">
                            @csrf
                            @method('PUT')
                            <p class="text-xs font-bold text-slate-700">Reschedule / Update Interview</p>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="round_name" value="{{ $interview->round_name }}" required class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                <select name="interview_type" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                    @foreach(\App\Models\Interview::TYPES as $val => $label)
                                        <option value="{{ $val }}" @selected($interview->interview_type === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <input type="datetime-local" name="scheduled_at" value="{{ $interview->scheduled_at->format('Y-m-d\TH:i') }}" required class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                <input type="number" name="duration_minutes" value="{{ $interview->duration_minutes }}" min="10" max="480" required class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                <select name="status" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                    @foreach(['scheduled', 'rescheduled', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" @selected($interview->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <select name="result" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                    @foreach(['pending', 'passed', 'failed', 'on_hold'] as $res)
                                        <option value="{{ $res }}" @selected($interview->result === $res)>{{ ucwords(str_replace('_', ' ', $res)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="url" name="meeting_link" value="{{ $interview->meeting_link }}" placeholder="Meeting link" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                            <input type="text" name="location" value="{{ $interview->location }}" placeholder="Location" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Save Changes</button>
                        </form>

                        <!-- Feedback Form -->
                        <form method="POST" action="{{ route('recruiter.interviews.feedback', $interview) }}" class="space-y-2.5 bg-blue-50/50 p-4 rounded-xl">
                            @csrf
                            <p class="text-xs font-bold text-blue-900">Record Interview Feedback</p>
                            <div class="grid grid-cols-3 gap-2">
                                <input type="number" name="technical_rating" min="1" max="5" value="{{ $interview->feedback?->technical_rating }}" placeholder="Tech (1-5)" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs bg-white">
                                <input type="number" name="communication_rating" min="1" max="5" value="{{ $interview->feedback?->communication_rating }}" placeholder="Comm (1-5)" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs bg-white">
                                <input type="number" name="overall_rating" min="1" max="5" value="{{ $interview->feedback?->overall_rating }}" placeholder="Overall (1-5)" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs bg-white">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <select name="recommendation" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs bg-white">
                                    <option value="">Recommendation</option>
                                    @foreach(['strongly_recommend' => 'Strongly Recommend', 'recommend' => 'Recommend', 'neutral' => 'Neutral', 'do_not_recommend' => 'Do Not Recommend'] as $rk => $rl)
                                        <option value="{{ $rk }}" @selected($interview->feedback?->recommendation === $rk)>{{ $rl }}</option>
                                    @endforeach
                                </select>
                                <select name="result" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs bg-white">
                                    @foreach(['pending', 'passed', 'failed', 'on_hold'] as $res)
                                        <option value="{{ $res }}" @selected($interview->result === $res)>Result: {{ ucwords(str_replace('_', ' ', $res)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <textarea name="comments" rows="2" required placeholder="Evaluation comments..." class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">{{ $interview->feedback?->comments }}</textarea>
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Save Feedback</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $interviews->links() }}</div>
    @endif
</div>
@endsection
