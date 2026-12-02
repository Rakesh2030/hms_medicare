<?php

namespace App\Policies;

use App\Models\MedicalRecord;
use App\Models\User;

class MedicalRecordPolicy
{
    /**
     * View a patient's history list / a single record.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('patient-history.view');
    }

    public function view(User $user, MedicalRecord $record): bool
    {
        return $user->can('patient-history.view');
    }

    public function create(User $user): bool
    {
        return $user->can('patient-history.create');
    }

    /**
     * Admins can correct any record.
     * Everyone else (e.g. Doctor) can edit only the records they wrote themselves.
     */
    public function update(User $user, MedicalRecord $record): bool
    {
        if (! $user->can('patient-history.update')) {
            return false;
        }

        return $user->hasAnyRole(['Super Admin', 'Admin'])
            || $record->recorded_by === $user->id;
    }

    // No delete permission on purpose: medical records are never removed from the UI.
}
