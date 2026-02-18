<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\IpAddresses;

use Illuminate\Database\Eloquent\Builder;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class IpAddressesTable extends TableComponent
{

    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'ip-addresses';
    }

    public function columns(): array
    {
        $columns = [
            [
                'title' => 'IP Address',
                'attribute' => 'ip'
            ],
            [
                'attribute' => 'postal_code'
            ],
            [
                'attribute' => 'city'
            ],

            [
                'attribute' => 'state'
            ],
            [
                'attribute' => 'region'
            ],
            [
                'attribute' => 'country'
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
        $ipAddressModelClass = config('core.models.ip_address');
        return $ipAddressModelClass::search($this->search);
    }
}
