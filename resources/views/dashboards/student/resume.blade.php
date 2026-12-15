@extends('layouts.app')

@section('title', 'My Resume')
@section('page-title', 'Resume Management')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900">Upload or Replace Resume</h2>
        <p class="text-sm text-slate-500 mt-1">PDF format only (max 5 MB). Stored securely for authorized recruiters and placement officers.</p>

        <form action="{{ route('student.resume.update') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <input type="file" name="resume" accept=".pdf,application/pdf" required
                   class="block w-full rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-5 text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white file:font-semibold hover:file:bg-blue-700">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">
                {{ $resume ? 'Replace Resume' : 'Upload Resume' }}
            </button>
        </form>

        @if($resume)
            <div class="mt-6 rounded-xl bg-blue-50 border border-blue-100 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1 text-sm">
                    <p class="font-bold text-blue-950">Active Resume: {{ $resume->original_name }}</p>
                    <p class="text-xs text-blue-800">
                        Size: {{ number_format($resume->file_size / 1024, 2) }} KB &bull;
                        Uploaded: {{ $resume->updated_at->format('d M Y, h:i A') }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('student.resume.preview') }}" target="_blank" class="px-3.5 py-2 rounded-lg bg-white border border-blue-200 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                        Preview PDF
                    </a>
                    <a href="{{ route('student.resume.download') }}" class="px-3.5 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                        Download
                    </a>
                    <form action="{{ route('student.resume.destroy') }}" method="POST" onsubmit="return confirm('Remove active resume?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 cursor-pointer">
                            Remove
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Resume Upload History</h3>
        @if($histories->isEmpty())
            <p class="text-sm text-slate-500">No resume upload history yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-2.5 pr-4">File Name</th>
                            <th class="py-2.5 pr-4">Size</th>
                            <th class="py-2.5 pr-4">Uploaded On</th>
                            <th class="py-2.5 pr-4">Status</th>
                            <th class="py-2.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($histories as $item)
                            <tr>
                                <td class="py-3 pr-4 font-medium text-slate-900">{{ $item->original_name }}</td>
                                <td class="py-3 pr-4 text-slate-500">{{ number_format(($item->file_size ?? 0) / 1024, 1) }} KB</td>
                                <td class="py-3 pr-4 text-slate-500">{{ $item->created_at->format('d M Y, h:i A') }}</td>
                                <td class="py-3 pr-4">
                                    <x-status-badge :status="$item->is_active ? 'active' : 'inactive'" />
                                </td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('student.resume.history.destroy', $item) }}" onsubmit="return confirm('Delete this resume history entry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
