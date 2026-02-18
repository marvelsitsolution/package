<?php

namespace SaiAshirwadInformatia\Core\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use SaiAshirwadInformatia\Core\Models\Project;

class ProjectPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Project|\App\Models\Project $project): bool
    {
        return $user->group_id === $project->group_id || $project->users()->where('users.id', $user->id)->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project|\App\Models\Project $project): bool
    {
        return $user->group_id === $project->group_id || $project->users()->where('users.id', $user->id)->exists();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project|\App\Models\Project $project): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project|\App\Models\Project $project): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project|\App\Models\Project $project): bool
    {
        return $user->isSuperAdmin();
    }
}
