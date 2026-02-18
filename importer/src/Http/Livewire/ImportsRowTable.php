<?php

namespace SaiAshirwadInformatia\Importer\Http\Livewire;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use SaiAshirwadInformatia\Core\Models\Project;
use SaiAshirwadInformatia\Importer\Models\Import;
use SaiAshirwadInformatia\Importer\Models\ImportRow;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class ImportsRowTable extends TableComponent
{
    public null|Project|\App\Models\Project $project = null;

    public string $model;

    public Import $import;
    public string $error_status = '';

    public function hasFilters(): string|null
    {
        return 'importer::import-row-filters';
    }

    public function resourceName(): string
    {
        return 'import_rows';
    }

    public function columns(): array
    {
        return [
            [
                'attribute' => 'created_at',
                'sort' => true,
                'mutator' => fn(Carbon $created_at) => $created_at->timezone('Asia/Kolkata')->format('d/m/Y h:i A'),
            ],
            [
                'attribute' => 'updated_at',
                'mutator' => fn(Carbon $updated_at) => $updated_at->timezone('Asia/Kolkata')->format('d/m/Y h:i A'),
            ],
            [
                'attribute' => 'row_number',
                'sort' => true,
            ],
            [
                'attribute' => 'errors',
            ],
            [
                'attribute' => 'has_errors',
            ],
        ];
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        return ImportRow::search($this->search)
            ->when(
                $this->error_status === 'failed',
                fn($q) => $q->where('has_errors', true)
            )
            ->when(
                $this->error_status === 'passed',
                fn($q) => $q->where('has_errors', false)
            )
            ->where('import_id', $this->import->id);
    }
}
