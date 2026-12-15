@extends('layouts.app')

@section('title', 'Role Management')
@section('page-title', 'Roles & Permissions')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-3">Create Custom Role</h2>
        <form method="POST" action="{{ route('admin.roles.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Role Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Department Coordinator" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Description</label>
                    <input type="text" name="description" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-2">Permissions</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                    @foreach($availablePermissions as $key => $label)
                        <label class="flex items-center gap-2 text-xs text-slate-700">
                            <input type="checkbox" name="permissions[]" value="{{ $key }}" class="rounded border-slate-300 text-blue-600">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">+ Create Role</button>
        </form>
    </div>

    <div class="space-y-4">
        @foreach($roles as $role)
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">{{ $role->name }} <span class="text-xs font-normal text-slate-500">({{ $role->slug }})</span></h3>
                        <p class="text-xs text-slate-500">Assigned Users: <strong>{{ $role->users_count }}</strong></p>
                    </div>
                    @if(!in_array($role->slug, ['student', 'recruiter', 'placement_officer', 'super_admin'], true) && !$role->is_system)
                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold cursor-pointer">Delete Role</button>
                        </form>
                    @endif
                </div>

                <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" name="name" value="{{ $role->name }}" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        <input type="text" name="description" value="{{ $role->description }}" placeholder="Description" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2">
                        @foreach($availablePermissions as $key => $label)
                            <label class="flex items-center gap-1.5 text-xs text-slate-700">
                                <input type="checkbox" name="permissions[]" value="{{ $key }}" @checked(in_array($key, $role->permissions ?? [], true)) class="rounded border-slate-300 text-blue-600">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Update Permissions</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
