<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->orderBy('id')->get();
        $availablePermissions = Role::availablePermissions();

        return view('dashboards.admin.roles', compact('roles', 'availablePermissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'in:' . implode(',', array_keys(Role::availablePermissions()))],
        ]);

        $slug = Str::slug($validated['name'], '_');
        if (Role::where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'A role with this identifier already exists.']);
        }

        $role = Role::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'permissions' => array_values($validated['permissions'] ?? []),
            'is_system' => false,
        ]);

        ActivityLogger::log('admin.role_created', "Created role '{$role->name}'.", $role);

        return back()->with('success', "Role '{$role->name}' created successfully.");
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'in:' . implode(',', array_keys(Role::availablePermissions()))],
        ]);

        $role->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'permissions' => array_values($validated['permissions'] ?? []),
        ]);

        ActivityLogger::log('admin.role_updated', "Updated permissions for role '{$role->name}'.", $role);

        return back()->with('success', "Role '{$role->name}' updated.");
    }

    public function destroy(Role $role)
    {
        if (in_array($role->slug, ['student', 'recruiter', 'placement_officer', 'super_admin'], true) || $role->is_system) {
            return back()->withErrors(['role' => 'Core system roles cannot be deleted.']);
        }

        if ($role->users()->exists()) {
            return back()->withErrors(['role' => 'Cannot delete a role that is currently assigned to users. Reassign users first.']);
        }

        $name = $role->name;
        $role->delete();
        ActivityLogger::log('admin.role_deleted', "Deleted role '{$name}'.");

        return back()->with('success', "Role '{$name}' deleted.");
    }
}
