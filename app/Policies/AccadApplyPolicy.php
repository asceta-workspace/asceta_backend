<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AccadApply;
use Illuminate\Auth\Access\HandlesAuthorization;

class AccadApplyPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AccadApply');
    }

    public function view(AuthUser $authUser, AccadApply $accadApply): bool
    {
        return $authUser->can('View:AccadApply');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AccadApply');
    }

    public function update(AuthUser $authUser, AccadApply $accadApply): bool
    {
        return $authUser->can('Update:AccadApply');
    }

    public function delete(AuthUser $authUser, AccadApply $accadApply): bool
    {
        return $authUser->can('Delete:AccadApply');
    }

    public function restore(AuthUser $authUser, AccadApply $accadApply): bool
    {
        return $authUser->can('Restore:AccadApply');
    }

    public function forceDelete(AuthUser $authUser, AccadApply $accadApply): bool
    {
        return $authUser->can('ForceDelete:AccadApply');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AccadApply');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AccadApply');
    }

    public function replicate(AuthUser $authUser, AccadApply $accadApply): bool
    {
        return $authUser->can('Replicate:AccadApply');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AccadApply');
    }

}