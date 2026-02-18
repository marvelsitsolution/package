<?php

namespace SaiAshirwadInformatia\LivewireTables\Abstracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

abstract class TableComponent extends Component
{
    use WithPagination;

    public int $livewireVersion = 2;
    public string $sortField = 'created_at';
    public bool $sortAsc = false;
    public string $search = '';
    public int $limit = 10;
    public bool $hasSearch = true;
    public array $perPage = [10, 20, 25, 50, 100];

    public function mount(): void
    {
        if (request()->has('limit')) {
            $this->limit = request()->query('limit', $this->limit);
        }
        $this->livewireVersion = method_exists($this, 'dispatch') ? 3 : 2;
    }

    public function sortBy($field): void
    {
        if ($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
            $this->sortField = $field;
        }
    }

    protected function getListeners()
    {
        return [
            'resourceDeleted' => 'resourceDeleted',
            'deleteMedia' => 'deleteMedia',
        ];
    }

    public function deleteMedia($field, $resource)
    {
        $key = $field . '_id';

        if (isset($this->$resource->$key) && isset($this->$resource->$field)) {
            $path = $this->$resource->$field->path;
            if (Storage::disk('s3')->exists($path)) {
                Storage::disk('s3')->delete($path);
            }
            $this->$resource->$field->delete();
            unset($this->$resource->$field);
            $this->$resource->$key = null;
            $this->$resource->update([$key => null]);

            if (method_exists($this, 'emit')) {
                $this->emit('showMessage', 'success', 'Media "' . $field . '" deleted successfully.');
            } else {
                $this->dispatch('showMessage', 'success', 'Media "' . $field . '" deleted successfully.');
            }
        }
    }

    public function resourceDeleted(): void
    {
        // Do nothing
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        $query = $this->query();
        if ($this->sortField) {
            $query->orderBy($this->sortField, $this->sortAsc ? 'ASC' : 'DESC');
        }

        return view($this->viewName(), [
            'resource' => $this->resourceName(),
            'columns' => $this->columns(),
            'rows' => $query->paginate($this->limit),
            'extraFilter' => $this->hasFilters(),
            'tableClass' => $this->tableClass()
        ]);
    }

    protected function viewName(): string
    {
        return 'livewire-tables::tables.index';
    }

    public function paginationView()
    {
        return 'livewire-tables::tables.tailwind';
    }

    public function paginationSimpleView()
    {
        return 'livewire-tables::tables.simple-tailwind';
    }

    public function tableClass(): string
    {
        return '';
    }

    protected function extraColumns(): array
    {
        return [];
    }

    protected function extraTools(): array
    {
        return [];
    }

    abstract public function hasFilters(): string|null;

    abstract public function resourceName(): string;

    abstract public function columns(): array;

    abstract public function query(): Builder|\Illuminate\Database\Query\Builder;
}
