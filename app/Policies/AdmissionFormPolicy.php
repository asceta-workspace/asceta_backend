<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AdmissionForm;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdmissionFormPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AdmissionForm');
    }

    public function view(AuthUser $authUser, AdmissionForm $admissionForm): bool
    {
        return $authUser->can('View:AdmissionForm');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AdmissionForm');
    }

    public function update(AuthUser $authUser, AdmissionForm $admissionForm): bool
    {
        return $authUser->can('Update:AdmissionForm');
    }

    public function delete(AuthUser $authUser, AdmissionForm $admissionForm): bool
    {
        return $authUser->can('Delete:AdmissionForm');
    }

    public function restore(AuthUser $authUser, AdmissionForm $admissionForm): bool
    {
        return $authUser->can('Restore:AdmissionForm');
    }

    public function forceDelete(AuthUser $authUser, AdmissionForm $admissionForm): bool
    {
        return $authUser->can('ForceDelete:AdmissionForm');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AdmissionForm');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AdmissionForm');
    }

    public function replicate(AuthUser $authUser, AdmissionForm $admissionForm): bool
    {
        return $authUser->can('Replicate:AdmissionForm');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AdmissionForm');
    }

}