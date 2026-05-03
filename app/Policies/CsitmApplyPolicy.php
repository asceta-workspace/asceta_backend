<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CsitmApply;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class CsitmApplyPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CsitmApply');
    }

    public function view(AuthUser $authUser, CsitmApply $csitmApply): bool
    {
        return $authUser->can('View:CsitmApply');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CsitmApply');
    }

    public function update(AuthUser $authUser, CsitmApply $csitmApply): bool
    {
        return $authUser->can('Update:CsitmApply');
    }

    public function delete(AuthUser $authUser, CsitmApply $csitmApply): bool
    {
        return $authUser->can('Delete:CsitmApply');
    }

    public function restore(AuthUser $authUser, CsitmApply $csitmApply): bool
    {
        return $authUser->can('Restore:CsitmApply');
    }

    public function forceDelete(AuthUser $authUser, CsitmApply $csitmApply): bool
    {
        return $authUser->can('ForceDelete:CsitmApply');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CsitmApply');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CsitmApply');
    }

    public function replicate(AuthUser $authUser, CsitmApply $csitmApply): bool
    {
        return $authUser->can('Replicate:CsitmApply');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CsitmApply');
    }
}
