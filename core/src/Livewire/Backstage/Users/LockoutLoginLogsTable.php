<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Users;

use Illuminate\Database\Eloquent\Builder;
use SaiAshirwadInformatia\Core\Enums\LoginStatus;
use SaiAshirwadInformatia\Core\Models\LoginLog;

class LockoutLoginLogsTable extends LoginLogsTable
{

    public function columns(): array
    {
        return array_merge([
            ['attribute' => 'email']
        ], parent::columns());
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        return LoginLog::query()
            ->where('status', LoginStatus::Lockout->value)
            ->with('ipAddress', 'userAgent');
    }
}
