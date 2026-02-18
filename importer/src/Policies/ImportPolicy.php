<?php

namespace SaiAshirwadInformatia\Importer\Policies;

use App\Enums\Role;
use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use SaiAshirwadInformatia\Importer\Models\Import;

class ImportPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        $project = request()->route('project');

        if (! $project) {
            $project = request()->input('project_id');
        }
        if ($project) {
            $projectClass = config('core.models.project');
            if (is_int($project)) {
                $project = $projectClass::find($project);
            }
            if ($user->projects()->where('projects.id', $project->id)->exists()) {
                return true;
            }
            if ($user->group_id) {
                return $project->group_id === $user->group_id;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\Import  $import
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Import $import)
    {
        if ($user->projects()->where('projects.id', $import->project_id)->exists()) {
            return true;
        }
        if ($user->group_id && $import->project->group_id) {
            return $import->project->group_id === $user->group_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        if ($user->hasRole(Role::Admin)) {
            $project = request()->route('project');
            if ($project) {
                $projectClass = config('core.models.project');
                if (is_int($project)) {
                    $project = $projectClass::find($project);
                }
                if ($user->projects()->where('projects.id', $project->id)->exists()) {
                    return true;
                }
                if ($user->group_id) {
                    return $project->group_id === $user->group_id;
                }
            }
        }

        return false;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\Import  $import
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Import $import)
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\Import  $import
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Import $import)
    {
        if ($user->hasRole(Role::Admin)) {
            if ($user->projects()->where('projects.id', $import->project_id)->exists()) {
                return true;
            }
            if ($user->group_id && $import->project->group_id) {
                return $import->project->group_id === $user->group_id;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\Import  $import
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Import $import)
    {
        if ($user->hasRole(Role::Admin)) {
            if ($user->projects()->where('projects.id', $import->project_id)->exists()) {
                return true;
            }
            if ($user->group_id && $import->project->group_id) {
                return $import->project->group_id === $user->group_id;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\Import  $import
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Import $import)
    {
        if ($user->hasRole(Role::Admin)) {
            if ($user->projects()->where('projects.id', $import->project_id)->exists()) {
                return true;
            }
            if ($user->group_id && $import->project->group_id) {
                return $import->project->group_id === $user->group_id;
            }
        }

        return false;
    }
}
