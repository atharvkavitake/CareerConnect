<?php

namespace App\Policies;

use App\Models\PlacementDrive;
use App\Models\User;

class PlacementDrivePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['student', 'recruiter', 'placement_officer', 'super_admin']);
    }

    public function manage(User $user): bool
    {
        return $user->hasRole(['placement_officer', 'super_admin']);
    }
}
