<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Mime;

use Illuminate\Database\Eloquent\Builder;
use SaiAshirwadInformatia\Core\Models\Mime;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class MimeTable extends TableComponent
{

    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'mime';
    }

    public function columns(): array
    {
        return [
            [
                'attribute' => 'extension'
            ],
            [
                'attribute' => 'mime'
            ],
            [
                'attribute' => 'description'
            ],
            [
                'title' => 'Media',
                'attribute' => 'media_count',
                'sort' => true
            ],
            [
                'title' => 'Actions',
                'tools' => ['edit']
            ]
        ];
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        return Mime::search($this->search)->withCount('media');
    }
}
