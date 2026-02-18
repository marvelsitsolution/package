<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Projects;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use SaiAshirwadInformatia\Core\Models\Company;
use SaiAshirwadInformatia\Core\Models\Group;
use SaiAshirwadInformatia\Core\Models\Project;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class ProjectsTable extends TableComponent
{

    public array $companies = [];
    public string $company = '';
    public array $groups = [];
    public string $group = '';
    public string $status = '1';

    public function mount(): void
    {
        /** @var User $user */
        $user = auth()->user();
        /** @var Company $companyClass */
        $companyClass = config('core.models.company');

        $this->companies = $companyClass::when(
            $user->group_id,
            fn($q) => $q->whereHas('projects', fn($q) => $q->where('group_id', $user->group_id)),
        )->when(
            !$user->group_id && !$user->isSuperAdmin(),
            fn($q) => $q->whereHas(
                'projects',
                fn($q) => $q->whereHas('users', fn($q) => $q->where('users.id', $user->id))
            )
        )->pluck('name', 'id')->toArray();

        if ($user->isSuperAdmin()) {
            /** @var Group $groupsClass */
            $groupsClass = config('core.models.group');
            $this->groups = $groupsClass::pluck('name', 'id')->toArray();
        }
    }

    public function updating($name, $value)
    {
        /** @var User $user */
        $user = auth()->user();
        if ($user->isSuperAdmin() && $name === 'group') {
            $this->companies = Company::when($value !== '', fn($q) => $q->whereHas('projects', fn($q) => $q->where('group_id', $value)))
                ->pluck('name', 'id')->toArray();
        }
    }

    public function hasFilters(): string|null
    {
        return 'project-filters';
    }

    public function resourceName(): string
    {
        return 'projects';
    }

    public function columns(): array
    {
        $columns = [
            [
                'attribute' => 'name',
                'sort' => true,
                'mutator_row' => fn(Project $project) => '<span class="text-xs">' . $project->name . '</span>'
            ],
        ];

        if (auth()->user()->isSuperAdmin()) {
            $columns[] = [
                'attribute' => 'group',
                'mutator' => fn(?Group $group) => '<span class="text-xs">' . $group?->name . '</span>',
            ];
        }

        $columns = array_merge($columns, [
            [
                'title' => 'Company',
                'mutator_row' => fn(Project $project) => (isset($project->company->logo) ?
                        '<img class="cursor-pointer h-12 mx-auto block" src="' . asset_cdn($project->company->logo->path) . '" />' : '')
                    . '<div class="text-center text-bold my-1">' . $project->company->name . '</div>'
            ],
            [
                'title' => 'Date Time',
                'attribute' => 'created_at',
                'sort' => true,
                'mutator_row' => fn(Project|\App\Models\Project $project) => Blade::render('<x-core::project_date_time :project="$project" />', compact('project'))
            ],
            [
                'title' => 'Storage',
                'attribute' => 'media_sum_size',
                'mutator' => fn($media_sum_size) => '<span class="text-xs">' . ($media_sum_size ? formatBytes($media_sum_size) : 'N/A') . '</span>'
            ],
        ]);

        if (count($this->extraColumns()) > 0) {
            $columns = array_merge($columns, $this->extraColumns());
        }

        if (auth()->user()->isSuperAdmin()) {
            $columns[] = [
                'title' => 'Action',
                'tools' => array_merge([
                    'projects.demo', 'projects.activate', 'edit', 'projects.stop'
                ], $this->extraTools())
            ];
        } else {
            $columns[] = [
                'title' => 'Action',
                'tools' => array_merge([
                    'projects.demo', 'projects.activate',
                ], $this->extraTools())
            ];
        }

        return $columns;
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        /** @var User $user */
        $user = auth()->user();
        $projectClass = config('core.models.project');
        return $projectClass::search($this->search)
            ->with('company')->withSum('media', 'size')
            ->when($this->company !== '', fn($q) => $q->where('company_id', $this->company))
            ->when($this->group !== '', fn($q) => $q->where('group_id', $this->group))
            ->when($user->group_id, fn($q) => $q->where('group_id', $user->group_id))
            ->when($this->status === '0', fn($q) => $q->whereNotNull('closed_at'))
            ->when($this->status === '1', fn($q) => $q->whereNull('closed_at'))
            ->when(
                !$user->group_id && !$user->isSuperAdmin(),
                fn($q) => $q->whereHas('users', fn($q) => $q->where('users.id', auth()->id()))
            );
    }
}
