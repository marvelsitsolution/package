<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\UserAgents;

use Illuminate\Database\Eloquent\Builder;
use SaiAshirwadInformatia\Core\Models\UserAgent;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class UserAgentsTable extends TableComponent
{

    public function hasFilters(): string|null
    {
        return 'user-agents-filters';
    }

    public function resourceName(): string
    {
        return 'user-agents';
    }

    public function columns(): array
    {
        $columns = [
            [
                'attribute' => 'user_agent',
                'mutator' => fn(string $userAgent) => '<span class="whitespace-nowrap" title="' . $userAgent . '">' .
                    str($userAgent)->limit(15) . '</span>'
            ],
            [
                'attribute' => 'browser',
                'mutator_row' => fn(UserAgent $userAgent) => $userAgent->browser . ' ' . $userAgent->browser_version
            ],
            [
                'attribute' => 'platform',
                'mutator_row' => fn(UserAgent $userAgent) => $userAgent->platform . ' ' . $userAgent->platform_version
            ],
            [
                'attribute' => 'created_at',
                'mutator' => fn($date) => $date->format('d/m/Y h:i A'),
                'sort' => true
            ]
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
        $userAgentModelClass = config('core.models.user_agent');
        return $userAgentModelClass::search($this->search);
    }
}
