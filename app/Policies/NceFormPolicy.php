<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\NceForm;
use Illuminate\Auth\Access\HandlesAuthorization;

class NceFormPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:NceForm');
    }

    public function view(AuthUser $authUser, NceForm $nceForm): bool
    {
        return $authUser->can('View:NceForm');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:NceForm');
    }

    public function update(AuthUser $authUser, NceForm $nceForm): bool
    {
        return $authUser->can('Update:NceForm');
    }

    public function delete(AuthUser $authUser, NceForm $nceForm): bool
    {
        return $authUser->can('Delete:NceForm');
    }

    public function restore(AuthUser $authUser, NceForm $nceForm): bool
    {
        return $authUser->can('Restore:NceForm');
    }

    public function forceDelete(AuthUser $authUser, NceForm $nceForm): bool
    {
        return $authUser->can('ForceDelete:NceForm');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:NceForm');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:NceForm');
    }

    public function replicate(AuthUser $authUser, NceForm $nceForm): bool
    {
        return $authUser->can('Replicate:NceForm');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:NceForm');
    }

}