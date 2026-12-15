<?php

namespace App\Policies;

use App\Models\Offer;
use App\Models\User;

class OfferPolicy
{
    public function view(User $user, Offer $offer): bool
    {
        if ($user->hasRole(['placement_officer', 'super_admin'])) {
            return true;
        }

        if ($user->hasRole('student')) {
            return $user->studentProfile?->id === $offer->student_profile_id;
        }

        if ($user->hasRole('recruiter')) {
            return $user->company_id === $offer->company_id;
        }

        return false;
    }

    public function respond(User $user, Offer $offer): bool
    {
        return $user->hasRole('student')
            && $user->studentProfile?->id === $offer->student_profile_id
            && $offer->status === 'pending'
            && ! $offer->isExpired();
    }
}
