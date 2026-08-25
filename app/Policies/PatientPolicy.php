<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PatientPolicy
{
    public function view(User $user, Patient $patient): bool
    {
        // Usuário só pode ver o paciente se tiver vínculo ativo
        // com pelo menos uma clínica em que o paciente também está vinculado
        return $patient->clinics()
            ->whereIn('clinics.id', $user->clinics()->pluck('clinics.id'))
            ->exists();
    }

    public function update(User $user, Patient $patient): bool
    {
        return $this->view($user, $patient);
    }

    public function create(User $user): bool
    {
        // Qualquer usuário vinculado a pelo menos uma clínica pode cadastrar paciente
        return $user->clinics()->exists();
    }
}