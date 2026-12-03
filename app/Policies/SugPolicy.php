<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Sug;
use Illuminate\Auth\Access\HandlesAuthorization;

class SugPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Sug');
    }

    public function view(AuthUser $authUser, Sug $sug): bool
    {
        return $authUser->can('View:Sug');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Sug');
    }

    public function update(AuthUser $authUser, Sug $sug): bool
    {
        return $authUser->can('Update:Sug');
    }

    public function delete(AuthUser $authUser, Sug $sug): bool
    {
        return $authUser->can('Delete:Sug');
    }

    public function restore(AuthUser $authUser, Sug $sug): bool
    {
        return $authUser->can('Restore:Sug');
    }

    public function forceDelete(AuthUser $authUser, Sug $sug): bool
    {
        return $authUser->can('ForceDelete:Sug');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Sug');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Sug');
    }

    public function replicate(AuthUser $authUser, Sug $sug): bool
    {
        return $authUser->can('Replicate:Sug');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Sug');
    }
}
