<?php

namespace App\Policies;

use App\Models\AppointmentRequest;
use App\Models\User;

class AppointmentRequestPolicy
{
    /**
     * A user with the Doctor role (and no admin role) sees only requests addressed to them.
     */
    private function ownOnly(User $user): bool
    {
        return $user->hasRole('Doctor') && ! $user->hasAnyRole(['Super Admin', 'Admin']);
    }

    public function viewAny(User $user): bool
    {
        return $user->can('appointment-requests.view');
    }

    public function view(User $user, AppointmentRequest $request): bool
    {
        if (! $user->can('appointment-requests.view')) {
            return false;
        }

        return ! $this->ownOnly($user) || $request->doctor?->user_id === $user->id;
    }

    // Confirm / reject
    public function update(User $user, AppointmentRequest $request): bool
    {
        return $user->can('appointment-requests.update');
    }

    public function delete(User $user, AppointmentRequest $request): bool
    {
        return $user->can('appointment-requests.delete');
    }
}
