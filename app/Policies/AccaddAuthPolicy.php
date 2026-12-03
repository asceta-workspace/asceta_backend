<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AccaddAuth;
use Illuminate\Auth\Access\HandlesAuthorization;

class AccaddAuthPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AccaddAuth');
    }

    public function view(AuthUser $authUser, AccaddAuth $accaddAuth): bool
    {
        return $authUser->can('View:AccaddAuth');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AccaddAuth');
    }

    public function update(AuthUser $authUser, AccaddAuth $accaddAuth): bool
    {
        return $authUser->can('Update:AccaddAuth');
    }

    public function delete(AuthUser $authUser, AccaddAuth $accaddAuth): bool
    {
        return $authUser->can('Delete:AccaddAuth');
    }

    public function restore(AuthUser $authUser, AccaddAuth $accaddAuth): bool
    {
        return $authUser->can('Restore:AccaddAuth');
    }

    public function forceDelete(AuthUser $authUser, AccaddAuth $accaddAuth): bool
    {
        return $authUser->can('ForceDelete:AccaddAuth');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AccaddAuth');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AccaddAuth');
    }

    public function replicate(AuthUser $authUser, AccaddAuth $accaddAuth): bool
    {
        return $authUser->can('Replicate:AccaddAuth');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AccaddAuth');
    }
}
