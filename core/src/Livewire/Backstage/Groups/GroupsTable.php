<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Groups;

use Illuminate\Database\Eloquent\Builder;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class GroupsTable extends TableComponent
{

    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'groups';
    }

    public function columns(): array
    {
        $columns = [
            [
                'attribute' => 'name'
            ],
            [
                'attribute' => 'start_date'
            ],
            [
                'title' => 'Support Name',
                'attribute' => 'support',
                'mutator' => fn(?array $support) => $support['name'] ?? 'N/A'
            ],
            [
                'title' => 'Support Email',
                'attribute' => 'support',
                'mutator' => fn(?array $support) => $support['email'] ?? 'N/A'
            ],
            [
                'title' => 'Support Phone',
                'attribute' => 'support',
                'mutator' => fn(?array $support) => $support['phone'] ?? 'N/A'
            ],
            [
                'title' => 'Support Types',
                'attribute' => 'support',
                'mutator' => fn(?array $support) => $support ? implode(', ', $support['types']) : 'N/A'
            ],
            [
                'attribute' => 'wati',
                'mutator' => fn(?array $wati) => isset($wati['tenant_id']) ? 'Configured' : 'Not Configured'
            ],
            [
                'attribute' => 'projects_count'
            ],
            [
                'attribute' => 'companies_count'
            ],
        ];
        if (count($this->extraColumns()) > 0) {
            $columns = array_merge($columns, $this->extraColumns());
        }
        $columns[] = [
            'title' => 'Action',
            'tools' => array_merge([
                'support', 'edit',
            ], $this->extraTools())
        ];
        return $columns;
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        $groupModelClass = config('core.models.group');
        $query = $groupModelClass::search($this->search);
        $withCount = [];
        if (config('core.modules.projects')) {
            $withCount[] = 'projects';
            $withCount[] = 'companies';
        }

        if (count($withCount) > 0) {
            $query->withCount($withCount);
        }

        return $query;
    }
}
