<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Users;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use SaiAshirwadInformatia\Core\Models\IpAddress;
use SaiAshirwadInformatia\Core\Models\LoginLog;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class LoginLogsTable extends TableComponent
{
    public ?User $user = null;

    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'user';
    }

    public function columns(): array
    {
        return [
            [
                'title' => 'Date',
                'attribute' => 'created_at',
                'sort' => true,
                'mutator' => fn(Carbon $date) => $date->timezone('Asia/Kolkata')->format('d/m/Y h:i A') . ' (' . $date->diffForHumans() . ')'
            ],
            [
                'title' => 'IP',
                'attribute' => 'ipAddress',
                'mutator' => fn(IpAddress $ipAddress) => $ipAddress->ip,
            ],
            [
                'title' => 'Map',
                'attribute' => 'ipAddress',
                'mutator' => fn(IpAddress $ipAddress) => '<a href="https://map.google.com/q?=' . $ipAddress->latitude . ',' . $ipAddress->longitude . '" target="_blank">Map</a>',
            ],
            [
                'title' => 'City',
                'attribute' => 'ipAddress',
                'mutator' => fn(IpAddress $ipAddress) => $ipAddress->city,
            ],
            [
                'title' => 'Region',
                'attribute' => 'ipAddress',
                'mutator' => fn(IpAddress $ipAddress) => $ipAddress->region,
            ],
            [
                'title' => 'State',
                'attribute' => 'ipAddress',
                'mutator' => fn(IpAddress $ipAddress) => $ipAddress->state,
            ],
            [
                'title' => 'Country',
                'attribute' => 'ipAddress',
                'mutator' => fn(IpAddress $ipAddress) => $ipAddress->country,
            ],
            [
                'title' => 'Platform',
                'attribute' => 'userAgent',
                'mutator' => fn($userAgent) => $userAgent->browser . ' ' . $userAgent->browser_version . ' on ' . $userAgent->platform . ' ' . $userAgent->platform_version,
            ]
        ];
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        return LoginLog::query()
            ->when($this->user, fn($q) => $q->where('user_id', $this->user->id))
            ->with('ipAddress', 'userAgent');
    }
}
