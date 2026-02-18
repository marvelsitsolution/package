<?php

namespace SaiAshirwadInformatia\Importer\Http\Livewire;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use SaiAshirwadInformatia\Core\Models\Project;
use SaiAshirwadInformatia\Importer\Enums\ImportStatus;
use SaiAshirwadInformatia\Importer\Models\Import;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class ImportsTable extends TableComponent
{
    public null|Project|\App\Models\Project $project;

    public string $model;

    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'imports';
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
                'attribute' => 'file_name',
            ],
            [
                'attribute' => 'total',
            ],
            [
                'title' => 'Records Identified in File',
                'attribute' => 'inserted',
            ],
            [
                'title' => 'Actual Rows Inserted',
                'attribute' => 'rows_count'
            ],
            [
                'attribute' => 'failed',
            ],
            [
                'attribute' => 'status',
                'mutator' => fn(ImportStatus $status) => $status->display(),
            ],
            [
                'attribute' => 'started_at',
                'mutator' => fn(?Carbon $started_at) => $started_at?->timezone('Asia/Kolkata')->format('d/m/Y h:i A') ?? 'N/A',
            ],
            [
                'attribute' => 'completed_at',
                'mutator' => fn(?Carbon $completed_at) => $completed_at?->timezone('Asia/Kolkata')->format('d/m/Y h:i A') ?? 'N/A',
            ],
            [
                'attribute' => 'tools',
                'view_component' => 'importer::imports-table-tools',
                'additional_data' => $this->project ? ['project' => $this->project, 'model' => $this->model] : ['model' => $this->model]
            ],
        ];
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        $class = str($this->model)->singular()->headline()->replace(' ', '')->prepend('App\\Models\\');

        return Import::search($this->search)
            ->withCount('rows')
            ->when(
                $this->project,
                fn($q) => $q->where('project_id', $this->project->id),
                fn($q) => $q->whereNull('project_id')
            )
            ->where('className', $class);
    }
}
