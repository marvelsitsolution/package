<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Companies;

use Illuminate\Database\Eloquent\Builder;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class CompaniesTable extends TableComponent
{

    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'companies';
    }

    public function columns(): array
    {
        $columns = [
            [
                'attribute' => 'name'
            ],
            [
                'attribute' => 'domain'
            ],
            [
                'attribute' => 'logo',
                'mutator' => fn($logo) => $logo ? '<img class="cursor-pointer h-8" src="' . asset_cdn($logo->path) . '" />' : 'N/A'
            ],
            [
                'title' => 'Industry',
                'mutator_row' => fn($company) => $company->industry->name
            ],
            [
                'title' => 'Projects',
                'attribute' => 'projects_count'
            ],
        ];
        if (count($this->extraColumns()) > 0) {
            $columns = array_merge($columns, $this->extraColumns());
        }
        $columns[] = [
            'title' => 'Action',
            'tools' => array_merge([
                'edit',
            ], $this->extraTools())
        ];

        return $columns;
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        $companyModelClass = config('core.models.company');
        $query = $companyModelClass::search($this->search);
        $query->with('industry', 'logo');
        if (config('core.modules.projects')) {
            $query->withCount('projects');
        }

        return $query;
    }
}
