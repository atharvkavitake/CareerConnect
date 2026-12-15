<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        if ($user->hasRole(['placement_officer', 'super_admin'])) {
            return true;
        }

        if ($user->hasRole('student')) {
            return $user->studentProfile?->id === $application->student_profile_id;
        }

        if ($user->hasRole('recruiter')) {
            return $user->company_id === $application->job?->company_id;
        }

        return false;
    }

    public function updateStatus(User $user, Application $application): bool
    {
        return $user->hasRole('recruiter')
            && $user->company_id === $application->job?->company_id;
    }

    public function withdraw(User $user, Application $application): bool
    {
        return $user->hasRole('student')
            && $user->studentProfile?->id === $application->student_profile_id
            && $application->canBeWithdrawn();
    }
}
