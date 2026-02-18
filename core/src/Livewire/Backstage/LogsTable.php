<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use SaiAshirwadInformatia\Core\Models\Activity;
use SaiAshirwadInformatia\Core\Models\Project;
use SaiAshirwadInformatia\LivewireTables\Abstracts\TableComponent;

class LogsTable extends TableComponent
{
    public null|Project|\App\Models\Project $project = null;
    public string $log_name;

    public function hasFilters(): string|null
    {
        return null;
    }

    public function resourceName(): string
    {
        return 'logs';
    }

    public function columns(): array
    {
        return [
            [
                'title' => 'Added On',
                'attribute' => 'created_at',
                'mutator' => fn(Carbon $created_at) => $created_at->timezone('Asia/Kolkata')->format('d/m/Y h:i A')
            ],
            [
                'attribute' => 'event'
            ],
            [
                'attribute' => 'subject',
                'mutator' => fn($subject) => $subject?->name
            ],
            [
                'attribute' => 'causer',
                'mutator' => fn($cause) => $cause?->name
            ],
            [
                'title' => 'Old',
                'attribute' => 'properties',
                'mutator' => fn(\Illuminate\Support\Collection $properties) => view('core::backstage.partials.table-data', ['data' => $properties['old'] ?? []])->render()
            ],
            [
                'title' => 'New',
                'attribute' => 'properties',
                'mutator' => fn(\Illuminate\Support\Collection $properties) => view('core::backstage.partials.table-data', ['data' => $properties['attributes'] ?? []])->render()
            ],
        ];
    }

    public function query(): Builder|\Illuminate\Database\Query\Builder
    {
        $log = $this->log_name;
        if ($this->project) {
            $log .= '_' . $this->project->id;
        }
        $class = 'App\\Models\\' . str($this->log_name)->singular()->headline();
        if (!class_exists($class)) {
            $class = 'SaiAshirwadInformatia\Core\Models\\' . str($this->log_name)->singular()->headline();
        }
        if (!class_exists($class)) {
            $class = null;
        }

        $matched_column = null;
        if ($class) {
            $object = new $class;
            $fillable = $object->getFillable();
            $columns = ['name', 'title', 'description'];

            foreach ($columns as $column) {
                if (in_array($column, $fillable)) {
                    $matched_column = $column;
                    break;
                }
            }
        }
        return Activity::search($this->search, $class, $matched_column)
            ->with('subject', 'causer')
            ->where('log_name', $log);
    }
}
