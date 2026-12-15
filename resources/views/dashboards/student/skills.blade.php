@extends('layouts.app')

@section('title', 'My Skills')
@section('page-title', 'Skills & Competencies')

@section('content')
<div class="space-y-6">
    <!-- Add Custom Skill -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-3">Add a Technical or Soft Skill</h2>
        <form method="POST" action="{{ route('student.skills.custom') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Skill Name *</label>
                <input type="text" name="name" required placeholder="e.g. TypeScript, Public Speaking"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Category *</label>
                <select name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach(['Technical', 'Programming', 'Database', 'AI/ML', 'Web Development', 'Tools', 'Soft Skills'] as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Proficiency *</label>
                <select name="proficiency_level" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Advanced">Advanced</option>
                </select>
            </div>
            <button type="submit" class="py-2 px-4 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">
                + Add Skill
            </button>
        </form>
    </div>

    <!-- Select from Available Skills -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-1">Manage Your Skill Matrix</h2>
        <p class="text-sm text-slate-500 mb-5">Select your skills and choose your proficiency level.</p>

        <form method="POST" action="{{ route('student.skills.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            @foreach($skills->groupBy('category') as $category => $categorySkills)
                <div>
                    <h3 class="text-sm font-bold text-blue-700 uppercase tracking-wider mb-3">{{ $category ?? 'Other Skills' }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($categorySkills as $skill)
                            @php
                                $selected = old('skills.' . $skill->id, $selectedSkills[$skill->id] ?? null);
                            @endphp
                            <div class="flex items-center justify-between gap-3 p-3 rounded-lg border border-slate-200 {{ $selected !== null ? 'bg-blue-50/40 border-blue-200' : 'bg-white' }}">
                                <label class="flex items-center gap-2.5 cursor-pointer flex-1">
                                    <input type="checkbox"
                                           name="skills[{{ $skill->id }}]"
                                           value="{{ $selected ?? 'Beginner' }}"
                                           {{ $selected !== null ? 'checked' : '' }}
                                           onchange="const sel = this.closest('div').querySelector('select'); sel.disabled = !this.checked; if(this.checked) this.value = sel.value;"
                                           class="w-4 h-4 rounded border-slate-300 text-blue-600">
                                    <span class="text-sm font-semibold text-slate-800">{{ $skill->name }}</span>
                                </label>
                                <select name="skills[{{ $skill->id }}]"
                                        {{ $selected === null ? 'disabled' : '' }}
                                        onchange="this.closest('div').querySelector('input[type=checkbox]').value = this.value"
                                        class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white disabled:bg-slate-100 disabled:text-slate-400">
                                    @foreach(['Beginner', 'Intermediate', 'Advanced'] as $lvl)
                                        <option value="{{ $lvl }}" @selected($selected === $lvl)>{{ $lvl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">
                    Save Skills
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
