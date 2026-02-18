<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Supports;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use SaiAshirwadInformatia\Core\Models\Support;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class SupportsTable extends TableComponent
{
    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'supports';
    }

    public function columns(): array
    {
        return [
            [
                'title' => 'Name',
                'attribute' => 'name'

            ],
            [
                'title' => 'Email',
                'attribute' => 'email'
            ],
            [
                'title' => 'Mobile',
                'attribute' => 'mobile'
            ],
            [
                'title' => 'Message',
                'attribute' => 'message',
            ],
            [
                'attribute' => 'extras',
                'mutator' => function (?array $extras) {
                    $line = '';
                    foreach ($extras ?? [] as $key => $value) {
                        $line .= $key . ': ' . $value . '<br>';
                    }
                    return $line;
                }
            ],
            [
                'title' => 'Replied At',
                'attribute' => 'replied_at',
                'mutator' => fn(?Carbon $replied_at) => $replied_at?->timezone('Asia/Kolkata')->format('d-m-Y h:i A') ?? 'Not Replied'
            ],
            [
                'title' => 'Action',
                'tools' => ['support-resolved']
            ]
        ];

    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        return Support::search($this->search);
    }
}
