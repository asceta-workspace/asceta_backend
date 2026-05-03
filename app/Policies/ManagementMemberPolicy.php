<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ManagementMember;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ManagementMemberPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ManagementMember');
    }

    public function view(AuthUser $authUser, ManagementMember $managementMember): bool
    {
        return $authUser->can('View:ManagementMember');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ManagementMember');
    }

    public function update(AuthUser $authUser, ManagementMember $managementMember): bool
    {
        return $authUser->can('Update:ManagementMember');
    }

    public function delete(AuthUser $authUser, ManagementMember $managementMember): bool
    {
        return $authUser->can('Delete:ManagementMember');
    }

    public function restore(AuthUser $authUser, ManagementMember $managementMember): bool
    {
        return $authUser->can('Restore:ManagementMember');
    }

    public function forceDelete(AuthUser $authUser, ManagementMember $managementMember): bool
    {
        return $authUser->can('ForceDelete:ManagementMember');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ManagementMember');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ManagementMember');
    }

    public function replicate(AuthUser $authUser, ManagementMember $managementMember): bool
    {
        return $authUser->can('Replicate:ManagementMember');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ManagementMember');
    }
}
