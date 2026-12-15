@extends('layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management & Role Assignment')

@section('content')
<div class="space-y-6">
    <!-- Create User Form -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-4">Create New User Account (Student, Recruiter, Placement Officer, or Admin)</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
                <input type="text" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Role *</label>
                <select name="role_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password *</label>
                <input type="password" name="password" required placeholder="Min 8 chars" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Confirm Password *</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Company (for Recruiters)</label>
                <select name="company_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">None</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="status" value="active">
            <div class="md:col-span-3 flex justify-end">
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                    + Create User
                </button>
            </div>
        </form>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="role_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Roles</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" @selected(request('role_id') == $role->id)>{{ $role->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">All Statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 flex items-center">Reset</a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Last Login</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-900">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500">{{ $u->email }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.users.update', $u) }}" class="flex flex-wrap items-center gap-1.5">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="name" value="{{ $u->name }}">
                                <input type="hidden" name="email" value="{{ $u->email }}">
                                <select name="role_id" class="rounded border border-slate-300 px-2 py-1 text-xs bg-white">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" @selected($u->role_id === $role->id)>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                <select name="status" class="rounded border border-slate-300 px-2 py-1 text-xs bg-white">
                                    @foreach(['active', 'inactive', 'suspended'] as $st)
                                        <option value="{{ $st }}" @selected(($u->status ?? 'active') === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded bg-blue-600 text-white text-xs font-semibold cursor-pointer">Save</button>
                            </form>
                        </td>
                        <td class="px-4 py-3"><x-status-badge :status="$u->status ?? 'active'" /></td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Delete user {{ $u->email }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold cursor-pointer">Delete</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Current User</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $users->links() }}</div>
</div>
@endsection
