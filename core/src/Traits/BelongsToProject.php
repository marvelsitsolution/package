<?php

namespace SaiAshirwadInformatia\Core\Traits;

use App\Models\Project;
use App\Models\User;

trait BelongsToProject
{
    protected function belongsToProject(User $user, null|Project|int $project = null): bool
    {
        $routeProject = null;

        $routeProject = request()->route('project');

        if (!$routeProject) {
            $routeProject = request()->input('project_id');
        }
        if (!$routeProject) {
            $routeProject = request()->input('serverMemo.data.project.id');
        }
        if (!$routeProject) {
            $routeProject = request()->input('serverMemo.dataMeta.models.project.id');
        }
        if (!$routeProject) {
            $data = request()->input('components.0.snapshot');
            if (!empty($data)) {
                $data = json_decode($data, true);
                if (isset($data['data']['project'][1]['key'])) {
                    $routeProject = $data['data']['project'][1]['key'];
                }
            }

        }
        if (!$project) {
            $project = $routeProject;
        }

        if ($project && $routeProject) {
            if (is_int($project) && is_int($routeProject) && $project !== $routeProject) {
                return false;
            }
            if ($project instanceof Project && is_int($routeProject) && $project->id !== $routeProject) {
                return false;
            }
            if ($routeProject instanceof Project && is_int($project) && $project !== $routeProject->id) {
                return false;
            }
            if ($project instanceof Project && $routeProject instanceof Project && $project->id !== $routeProject->id) {
                return false;
            }
        }

        if ($project) {
            if (is_int($project)) {
                $projectClass = config('core.models.project');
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
}
