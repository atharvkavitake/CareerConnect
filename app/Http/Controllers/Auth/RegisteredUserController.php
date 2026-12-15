<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    /**
     * Display the student registration form.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Process student registration.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $studentRole = Role::where('slug', 'student')->firstOrFail();

        $user = DB::transaction(function () use ($validated, $studentRole) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'status' => 'active',
            ]);

            // Assign the Student role securely (never from request input)
            $user->role()->associate($studentRole);
            $user->save();

            StudentProfile::create([
                'user_id' => $user->id,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLogger::log(
            'auth.student_registered',
            "New student registered: {$user->name} ({$user->email}).",
            $user,
            [],
            $user->id,
            $request
        );

        return redirect()->route('dashboard.student')
            ->with('success', 'Your student account has been created! Complete your profile to get started.');
    }
}
