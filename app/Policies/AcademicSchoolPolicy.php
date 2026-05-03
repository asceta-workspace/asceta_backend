<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AcademicSchool;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class AcademicSchoolPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AcademicSchool');
    }

    public function view(AuthUser $authUser, AcademicSchool $academicSchool): bool
    {
        return $authUser->can('View:AcademicSchool');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AcademicSchool');
    }

    public function update(AuthUser $authUser, AcademicSchool $academicSchool): bool
    {
        return $authUser->can('Update:AcademicSchool');
    }

    public function delete(AuthUser $authUser, AcademicSchool $academicSchool): bool
    {
        return $authUser->can('Delete:AcademicSchool');
    }

    public function restore(AuthUser $authUser, AcademicSchool $academicSchool): bool
    {
        return $authUser->can('Restore:AcademicSchool');
    }

    public function forceDelete(AuthUser $authUser, AcademicSchool $academicSchool): bool
    {
        return $authUser->can('ForceDelete:AcademicSchool');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AcademicSchool');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AcademicSchool');
    }

    public function replicate(AuthUser $authUser, AcademicSchool $academicSchool): bool
    {
        return $authUser->can('Replicate:AcademicSchool');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AcademicSchool');
    }
}
