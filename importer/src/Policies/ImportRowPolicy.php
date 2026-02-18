<?php

namespace SaiAshirwadInformatia\Importer\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use SaiAshirwadInformatia\Importer\Models\ImportRow;

class ImportRowPolicy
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

        if (!$project) {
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
     * @param \App\Models\ImportRow $importRow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ImportRow $importRow)
    {
        if ($importRow->import->project->users()->where('users.id', $user->id)->exists()) {
            return true;
        }
        if ($user->group_id && $importRow->import->project->group_id) {
            return $importRow->import->project->group_id === $user->group_id;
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
        return false;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param \App\Models\ImportRow $importRow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ImportRow $importRow)
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param \App\Models\ImportRow $importRow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ImportRow $importRow)
    {
        if ($importRow->import->project->users()->where('users.id', $user->id)->exists()) {
            return true;
        }
        if ($user->group_id && $importRow->import->project->group_id) {
            return $importRow->import->project->group_id === $user->group_id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param \App\Models\ImportRow $importRow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ImportRow $importRow)
    {
        if ($importRow->import->project->users()->where('users.id', $user->id)->exists()) {
            return true;
        }
        if ($user->group_id && $importRow->import->project->group_id) {
            return $importRow->import->project->group_id === $user->group_id;
        }

        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param \App\Models\ImportRow $importRow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ImportRow $importRow)
    {
        if ($importRow->import->project->users()->where('users.id', $user->id)->exists()) {
            return true;
        }
        if ($user->group_id && $importRow->import->project->group_id) {
            return $importRow->import->project->group_id === $user->group_id;
        }

        return false;
    }
}
