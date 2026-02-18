<?php

namespace SaiAshirwadInformatia\Exporter;

use AnourValar\EloquentSerialize\Facades\EloquentSerializeFacade;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\SerializableClosure\SerializableClosure;

class Exporter
{
    protected string $filename;
    protected array $columns;
    protected Builder|\Illuminate\Database\Query\Builder $query;
    protected \Closure $fields;
    protected \Closure $additionalData;
    protected array $to = [];
    protected array $cc = [];
    protected array $bcc = [];
    protected string $separator = ',';
    protected int $chunk = 1000;

    public function __call(string $name, array $arguments)
    {
        if (property_exists($this, $name) && count($arguments) === 1) {
            $this->$name = $arguments[0];
        }

        return $this;
    }

    public function queue(): void
    {
        \SaiAshirwadInformatia\Exporter\Jobs\ExportCsvJob::dispatch(
            filename: $this->filename,
            columns: $this->columns,
            query: EloquentSerializeFacade::serialize($this->query),
            fields: serialize(new SerializableClosure($this->fields)),
            additionalData: serialize(new SerializableClosure($this->additionalData)),
            to: $this->to,
            cc: $this->cc,
            bcc: $this->bcc,
            separator: $this->separator,
            chunk: $this->chunk,
            userId: auth()->user()->id
        );
    }

    public function sync(): void
    {
        \SaiAshirwadInformatia\Exporter\Jobs\ExportCsvJob::dispatchSync(
            filename: $this->filename,
            columns: $this->columns,
            query: EloquentSerializeFacade::serialize($this->query),
            fields: serialize(new SerializableClosure($this->fields)),
            additionalData: serialize(new SerializableClosure($this->additionalData)),
            to: $this->to,
            cc: $this->cc,
            bcc: $this->bcc,
            separator: $this->separator,
            chunk: $this->chunk,
            userId: auth()->user()->id
        );
    }
}
