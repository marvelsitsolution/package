<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Industries;

use Illuminate\Database\Eloquent\Builder;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class IndustriesTable extends TableComponent
{

    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'industries';
    }

    public function columns(): array
    {
        $columns = [
            [
                'attribute' => 'name'
            ],
            [
                'attribute' => 'companies_count'
            ],
            [
                'attribute' => 'projects_count'
            ]
        ];
        if (count($this->extraColumns()) > 0) {
            $columns = array_merge($columns, $this->extraColumns());
        }
        $columns[] = [
            'title' => 'Action',
            'tools' =>  array_merge([
                'edit',
            ], $this->extraTools())
        ];
        return $columns;
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        $industryModelClass = config('core.models.industry');
        $query = $industryModelClass::search($this->search);
        $withCount = [];
        if (config('core.modules.companies')) {
            $withCount[] = 'companies';
        }
        if (config('core.modules.projects')) {
            $withCount[] = 'projects';
        }

        $query->withCount($withCount);

        return $query;
    }
}
