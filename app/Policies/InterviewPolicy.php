<?php

namespace App\Policies;

use App\Models\Interview;
use App\Models\User;

class InterviewPolicy
{
    public function view(User $user, Interview $interview): bool
    {
        if ($user->hasRole(['placement_officer', 'super_admin'])) {
            return true;
        }

        if ($user->hasRole('student')) {
            return $user->studentProfile?->id === $interview->application?->student_profile_id;
        }

        if ($user->hasRole('recruiter')) {
            return $user->company_id === $interview->application?->job?->company_id;
        }

        return false;
    }

    public function manage(User $user, Interview $interview): bool
    {
        return $user->hasRole('recruiter')
            && $user->company_id === $interview->application?->job?->company_id;
    }
}
