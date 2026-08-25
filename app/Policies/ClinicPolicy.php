<?php

namespace App\Policies;

use App\Models\Clinic;
use App\Models\User;

class ClinicPolicy
{
    public function view(User $user, Clinic $clinic): bool
    {
        return $user->clinics()
            ->where('clinics.id', $clinic->id)
            ->wherePivot('active', true)
            ->exists();
    }

    public function update(User $user, Clinic $clinic): bool
    {
        return $user->clinics()
            ->where('clinics.id', $clinic->id)
            ->wherePivot('active', true)
            ->wherePivot('role', 'coordinator')
            ->exists();
    }

    public function manageMembers(User $user, Clinic $clinic): bool
    {
        return $user->clinics()
            ->where('clinics.id', $clinic->id)
            ->wherePivot('active', true)
            ->wherePivot('role', 'coordinator')
            ->exists();
    }
}