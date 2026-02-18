<?php

namespace SaiAshirwadInformatia\LivewireTables\Abstracts;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use SaiAshirwadInformatia\Exporter\Facades\Exporter;

abstract class ExportableTableComponent extends TableComponent
{
    public bool $hasExports = true;
    public bool $downloading = false;

    abstract public function csvFields(): \Closure;

    abstract function csvFilename(): string;

    abstract function csvColumns(): array;

    abstract function csvQuery(): Builder|\Illuminate\Database\Query\Builder;

    protected function prepareAdditionalData(): \Closure
    {
        return function (): array {
            return [];
        };
    }

    protected function getListeners()
    {
        return [
            'downloaded' => 'downloaded'
        ];
    }

    public function notifyTo(): array
    {
        /** @var User $user */
        $user = auth()->user();
        return [
            [
                "name" => $user->name,
                "email" => $user->email
            ],
        ];
    }

    public function notifyCc(): array
    {
        return [

        ];
    }

    public function export()
    {
        Exporter::filename($this->csvFilename())
            ->columns($this->csvColumns())
            ->query($this->csvQuery()->orderBy($this->sortField, $this->sortAsc ? 'ASC' : 'DESC'))
            ->fields($this->csvFields())
            ->additionalData($this->prepareAdditionalData())
            ->to($this->notifyTo())
            ->cc($this->notifyCc())
            ->queue();

        $this->downloading = true;

        if (method_exists($this, 'dispatch')) {
            $this->dispatch('showMessage', 'success', 'Export should be emailed to you shortly!');
        } else {
            $this->emit('showMessage', 'success', 'Export should be emailed to you shortly!');
        }
    }

    public function downloaded()
    {
        $this->downloading = false;
    }
}
