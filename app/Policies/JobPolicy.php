<?php

namespace App\Policies;

use App\Models\Job;
use App\Models\User;

class JobPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['recruiter', 'placement_officer', 'super_admin', 'student']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('recruiter')
            && $user->company !== null
            && $user->company->isVerifiedAndActive();
    }

    public function update(User $user, Job $job): bool
    {
        return $user->hasRole('recruiter') && $user->company_id === $job->company_id;
    }

    public function delete(User $user, Job $job): bool
    {
        return ($user->hasRole('recruiter') && $user->company_id === $job->company_id)
            || $user->hasRole('super_admin');
    }

    public function moderate(User $user): bool
    {
        return $user->hasRole(['placement_officer', 'super_admin']);
    }
}
