<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login form.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Authenticate the user.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if (! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Your account is currently ' . ($user->status ?? 'inactive') . '. Please contact the administrator.',
                ]);
        }

        $role = $user->role?->slug;

        $dashboards = [
            'student' => '/dashboard/student',
            'recruiter' => '/dashboard/recruiter',
            'placement_officer' => '/dashboard/placement-officer',
            'super_admin' => '/dashboard/admin',
        ];

        if (! isset($dashboards[$role])) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')
                ->withErrors([
                    'email' => 'Your account does not have a valid role.',
                ]);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        ActivityLogger::log(
            'auth.login',
            "{$user->name} ({$role}) signed in.",
            $user,
            ['role' => $role],
            $user->id,
            $request
        );

        return redirect()->intended($dashboards[$role]);
    }

    /**
     * Log out the authenticated user.
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            ActivityLogger::log(
                'auth.logout',
                "{$user->name} signed out.",
                $user,
                [],
                $user->id,
                $request
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'You have been logged out successfully.');
    }
}
