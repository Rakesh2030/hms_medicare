<?php

namespace App\Policies;

use App\Models\PatientAppointment;
use App\Models\User;

class PatientAppointmentPolicy
{
    /**
     * A user with the Doctor role (and no admin role) sees only their own appointments.
     */
    private function ownOnly(User $user): bool
    {
        return $user->hasRole('Doctor') && ! $user->hasAnyRole(['Super Admin', 'Admin']);
    }

    private function isOwn(User $user, PatientAppointment $appointment): bool
    {
        return $appointment->doctor?->user_id === $user->id;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('patient-appointments.view');
    }

    public function view(User $user, PatientAppointment $appointment): bool
    {
        return $user->can('patient-appointments.view')
            && (! $this->ownOnly($user) || $this->isOwn($user, $appointment));
    }

    public function create(User $user): bool
    {
        return $user->can('patient-appointments.create');
    }

    /**
     * Reschedule and status changes.
     */
    public function update(User $user, PatientAppointment $appointment): bool
    {
        return $user->can('patient-appointments.update')
            && (! $this->ownOnly($user) || $this->isOwn($user, $appointment));
    }

    // No delete on purpose: appointments are cancelled, never removed.
}
