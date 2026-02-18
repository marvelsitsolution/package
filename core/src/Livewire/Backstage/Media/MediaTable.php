<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Media;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use SaiAshirwadInformatia\Core\Models\Company;
use SaiAshirwadInformatia\Core\Models\Project;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class MediaTable extends TableComponent
{

    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'media';
    }

    public function columns(): array
    {
        $columns = [
            [
                'attribute' => 'created_at',
                'mutator' => fn(Carbon $carbon) => $carbon->timezone('Asia/Kolkata')->format('d/m/Y h:i A')
            ],
            [
                'attribute' => 'name'
            ],
            [
                'attribute' => 'extension'
            ],
            [
                'attribute' => 'size',
                'mutator' => fn($size) => formatBytes($size),
                'sort' => true
            ],
            [
                'attribute' => 'project',
                'mutator' => fn(null|Project|\App\Models\Project $project) => $project?->name
            ],
            [
                'mutator' => 'company',
                'mutator' => fn(null|Company|\App\Models\Company $company) => $company?->name
            ]
        ];
        if (count($this->extraColumns()) > 0) {
            $columns = array_merge($columns, $this->extraColumns());
        }
        $columns[] = [
            'title' => 'Action',
            'tools' => array_merge([
                'delete',
            ], $this->extraTools())
        ];

        return $columns;
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        $mediaModelClass = config('core.models.media');
        $query = $mediaModelClass::search($this->search);
        $query->with('project', 'company');

        return $query;
    }
}
