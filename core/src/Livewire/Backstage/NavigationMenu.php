<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage;

use App\Models\User;
use SaiAshirwadInformatia\Core\Models\Project;

class NavigationMenu extends \Laravel\Jetstream\Http\Livewire\NavigationMenu
{
    public Project|\App\Models\Project|null $project = null;
    public bool $hide_projects = false;

    public function mount()
    {
        $projectClass = config('core.models.project');
        if (!$this->project && request()?->route('project')) {
            $project = request()?->route('project');
            if ($project && !($project instanceof $projectClass)) {
                $project = $projectClass::findOrFail(request()?->route('project'));
            }
            $this->project = $project;
        }

        /** @var User $user */
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->projects()->count() === 1) {
            $this->project = $user->projects()->first();
            $this->hide_projects = true;
        }
    }
}
