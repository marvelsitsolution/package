<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Users;

use Illuminate\Database\Eloquent\Builder;
use SaiAshirwadInformatia\Core\Models\Group;
use SaiAshirwadInformatia\Core\Models\LoginLog;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class UsersTable extends TableComponent
{
    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'users';
    }

    public function columns(): array
    {
        $columns = [
            [
                'attribute' => 'name'
            ],
            [
                'attribute' => 'mobile'
            ],
            [
                'attribute' => 'email'
            ],
            [
                'attribute' => 'role',
                'mutator' => fn($role) => $role->name ?? ''
            ],
            [
                'attribute' => 'group',
                'mutator' => fn(?Group $group) => $group?->name
            ],
            [
                'title' => 'Last login',
                'attribute' => 'recentLogin',
                'mutator' => fn(?LoginLog $login) => $login ? $login->created_at->timezone('Asia/Kolkata')->format('d/m/Y h:i A') . ' (' . $login->created_at->diffForHumans() . ')' : ''
            ],
        ];
        if (config('core.modules.projects')) {
            $columns[] = [
                'title' => 'Projects',
                'attribute' => 'projects_count'
            ];
        }
        if (count($this->extraColumns()) > 0) {
            $columns = array_merge($columns, $this->extraColumns());
        }
        $columns[] = [
            'title' => 'Action',
            'tools' => array_merge([
                'impersonate', 'login-logs', 'invite', 'change-password', 'edit', 'delete',
            ], $this->extraTools())
        ];

        return $columns;
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        $userClass = config('core.models.user');
        $query = $userClass::search($this->search)
            ->with('recentLogin');
        if (config('core.modules.projects')) {
            $query->withCount('projects')->with('group');
        }

        return $query;
    }
}
