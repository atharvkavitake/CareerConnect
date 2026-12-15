<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['role', 'company'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->where('name', 'like', $term)->orWhere('email', 'like', $term);
            })
            ->when($request->filled('role_id'), fn ($q) => $q->where('role_id', $request->role_id))
            ->when($request->filled('role_slug'), fn ($q) => $q->whereHas('role', fn ($rq) => $rq->where('slug', $request->role_slug)))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $roles = Role::orderBy('name')->get();
        $companies = Company::orderBy('name')->get();

        return view('dashboards.admin.users', compact('users', 'roles', 'companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        $user = DB::transaction(function () use ($validated, $role) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
                'status' => $validated['status'],
            ]);

            $user->role()->associate($role);
            if ($role->slug === 'recruiter' && ! empty($validated['company_id'])) {
                $user->company_id = $validated['company_id'];
            }
            $user->save();

            if ($role->slug === 'student') {
                StudentProfile::firstOrCreate(['user_id' => $user->id]);
            }

            return $user;
        });

        ActivityLogger::log('admin.user_created', "Admin created user {$user->email} with role {$role->name}.", $user);

        return redirect()->route('admin.users.index')->with('success', "User '{$user->name}' created successfully.");
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role_id' => ['required', 'exists:roles,id'],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],
            'company_id' => ['nullable', 'exists:companies,id'],
        ]);

        $newRole = Role::findOrFail($validated['role_id']);

        // Safeguard: prevent admin from suspending themselves or removing last super_admin
        if ($user->id === $request->user()->id) {
            if ($validated['status'] !== 'active') {
                return back()->withErrors(['status' => 'You cannot deactivate or suspend your own account.']);
            }
            if ($user->role?->slug === 'super_admin' && $newRole->slug !== 'super_admin') {
                return back()->withErrors(['role_id' => 'You cannot demote your own Super Admin role.']);
            }
        }

        if ($user->role?->slug === 'super_admin' && ($newRole->slug !== 'super_admin' || $validated['status'] !== 'active')) {
            $otherSuperAdmins = User::whereHas('role', fn ($q) => $q->where('slug', 'super_admin'))
                ->where('id', '!=', $user->id)
                ->where('status', 'active')
                ->count();

            if ($otherSuperAdmins === 0) {
                return back()->withErrors(['role_id' => 'At least one active Super Admin must remain in the system.']);
            }
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
        ]);

        $user->role()->associate($newRole);
        $user->company_id = $newRole->slug === 'recruiter' ? ($validated['company_id'] ?? $user->company_id) : null;
        $user->save();

        if ($newRole->slug === 'student') {
            StudentProfile::firstOrCreate(['user_id' => $user->id]);
        }

        ActivityLogger::log('admin.user_updated', "Updated user {$user->email} (Role: {$newRole->name}, Status: {$validated['status']}).", $user);

        return back()->with('success', "User '{$user->name}' updated.");
    }

    public function updateStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ]);

        if ($user->id === $request->user()->id && $validated['status'] !== 'active') {
            return back()->withErrors(['status' => 'You cannot deactivate or suspend your own account.']);
        }

        if ($user->role?->slug === 'super_admin' && $validated['status'] !== 'active') {
            $otherSuperAdmins = User::whereHas('role', fn ($q) => $q->where('slug', 'super_admin'))
                ->where('id', '!=', $user->id)
                ->where('status', 'active')
                ->count();

            if ($otherSuperAdmins === 0) {
                return back()->withErrors(['status' => 'Cannot deactivate the last active Super Admin.']);
            }
        }

        $user->update(['status' => $validated['status']]);
        ActivityLogger::log('admin.user_status_changed', "Changed user {$user->email} status to {$validated['status']}.", $user);

        return back()->with('success', "Account status updated to " . ucfirst($validated['status']) . '.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }

        if ($user->role?->slug === 'super_admin') {
            $otherSuperAdmins = User::whereHas('role', fn ($q) => $q->where('slug', 'super_admin'))
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherSuperAdmins === 0) {
                return back()->withErrors(['user' => 'Cannot delete the last Super Admin account.']);
            }
        }

        $email = $user->email;
        $user->delete();
        ActivityLogger::log('admin.user_deleted', "Deleted user account {$email}.");

        return back()->with('success', "User '{$email}' deleted.");
    }
}
