<?php

namespace SaiAshirwadInformatia\Importer;

use Carbon\Carbon;
use Illuminate\Support\Enumerable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\LazyCollection;
use SaiAshirwadInformatia\Importer\Enums\ImportStatus;
use SaiAshirwadInformatia\Importer\Jobs\ProcessImportsJob;
use SaiAshirwadInformatia\Importer\Models\Import;
use SaiAshirwadInformatia\Importer\Models\ImportRow;
use SaiAshirwadInformatia\Importer\Rules\ColumnValidatorInterface;
use SaiAshirwadInformatia\Importer\Rules\Imports\NotEmptyValidator;
use SplFileObject;

abstract class Importer
{
    protected ?SplFileObject $file = null;

    protected ?string $localPath = null;

    protected array $headers = [];

    private function __construct(protected Import $import)
    {

    }

    public static function newInstance(Import $import): self
    {
        $class = get_called_class();

        return new $class($import);
    }

    protected function initialize(): void
    {
        //
    }

    protected function insertDataOverrides(array $item): array
    {
        return [];
    }

    protected function insertIntoDatabase(Enumerable $validDataChunk): int
    {
        $uniqueColumns = $this->uniqueColumns();
        $class = $this->modelClassName();
        $columns = array_keys($validDataChunk->first());

        if (count($uniqueColumns) > 0 || in_array('id', $columns, true)) {

            foreach ($uniqueColumns as $key) {
                unset($columns[$key]);
            }
            $data = $validDataChunk->toArray();

            if (in_array('id', $columns, true)) {
                $inserts = [];
                foreach ($data as $_data) {
                    $id = trim($_data['id']);

                    if (isset($_data['created_at'])) {
                        unset($_data['created_at']);
                    }
                    if (isset($_data['updated_at'])) {
                        unset($_data['updated_at']);
                    }

                    array_map(function ($value) {
                        $value = trim($value);
                        if (empty($value)) {
                            $value = null;
                        }

                        return $value;
                    }, $_data);

                    if (!empty($id)) {
                        $class::where('id', $id)->update($_data);
                    } else {
                        unset($_data['id']);
                        $inserts[] = $_data;
                    }
                }

                if (count($inserts)) {
                    if ($this->hasUniqueDatabaseColumns()) {
                        return $class::upsert($inserts, $uniqueColumns, $columns);
                    }
                    foreach ($inserts as $_data) {
                        $uniqueData = [];
                        foreach ($uniqueColumns as $column) {
                            $uniqueData[$column] = trim($_data[$column]);
                            unset($_data[$column]);
                        }
                        $class::updateOrCreate($uniqueData, $_data);
                    }

                    return count($data);
                }

                return count($data);
            }

            if ($this->hasUniqueDatabaseColumns()) {
                return $class::upsert($data, $uniqueColumns, $columns);
            }

            foreach ($data as $_data) {
                $uniqueData = [];
                foreach ($uniqueColumns as $column) {
                    $uniqueData[$column] = $_data[$column];
                    unset($_data[$column]);
                }
                $class::updateOrCreate($uniqueData, $_data);

            }

            return count($data);
        }

        return $class::insert($validDataChunk->toArray());

    }

    public function validHeaders(): array
    {
        $columns = $this->columns();

        return array_keys($columns);
    }

    public function requiredHeaders(): array
    {
        $columns = [];
        foreach ($this->columns() as $column_name => $properties) {
            foreach ($properties['validators'] ?? [] as $key => $instance) {
                if ($instance instanceof NotEmptyValidator) {
                    $columns[] = $column_name;
                }
            }
        }

        return $columns;
    }

    public function hasValidHeaders(): array
    {
        $file = $this->streamCSV();
        $currentHeaders = collect($file->fgetcsv($this->separator()))->map(fn($header) => trim($header))->toArray();
        $file = null;
        $validHeaders = $this->requiredHeaders();
        $missingHeaders = [];
        foreach ($validHeaders as $header) {
            if (!in_array($header, $currentHeaders, true)) {
                $missingHeaders[] = $header;
            }
        }

        return $missingHeaders;
    }

    public function queue(): void
    {
        ProcessImportsJob::dispatch(
            import: $this->import,
            className: get_called_class(),
            to: $this->notifyTo(),
            cc: $this->notifyCC()
        );
    }

    protected function streamCSV(): SplFileObject
    {
        Storage::disk('s3')->getClient()->registerStreamWrapper();

        $path = $this->import->path;

        $root = config('filesystems.disks.s3.root');
        $bucket = config('filesystems.disks.s3.bucket');

        if (!empty($root)) {
            $path = 's3://' . $bucket . '/' . $root . '/' . $path;
        } else {
            $path = 's3://' . $bucket . '/' . $path;
        }


        $file = new SplFileObject($path, 'rb');

        $file->setFlags(
            SplFileObject::READ_CSV
            | SplFileObject::READ_AHEAD
            | SplFileObject::SKIP_EMPTY
            | SplFileObject::DROP_NEW_LINE
        );

        return $file;
    }

    protected function downloadCSV(): void
    {
        $importFile = Storage::disk('s3')->get($this->import->path);
        $this->localPath = time() . '.csv';
        Storage::disk('local')->put($this->localPath, $importFile);
        $importFile = null;

        $this->file = new SplFileObject(Storage::disk('local')->path($this->localPath), 'rb');

        $this->file->setFlags(
            SplFileObject::READ_CSV
            | SplFileObject::READ_AHEAD
            | SplFileObject::SKIP_EMPTY
            | SplFileObject::DROP_NEW_LINE
        );
    }

    protected function validateRow(array $row): ?array
    {
        $errors = null;

        foreach ($this->columns() as $columnHeader => $columnDefinition) {
            $validators = [];
            $columnValue = null;
            $isColumnAvailable = false;
            foreach ($row as $column_name => $value) {
                if ($columnDefinition['column'] === $column_name) {
                    $validators = $columnDefinition['validators'] ?? [];
                    $columnValue = $value;
                    $isColumnAvailable = true;
                }
            }
            if (!$isColumnAvailable) {
                continue;
            }
            /** @var ColumnValidatorInterface $validator */
            foreach ($validators as $validator) {
                if ($error = $validator->validate($columnHeader, $columnValue, $columnDefinition['column'])) {
                    $errors[] = $error;
                }
            }
        }

        return $errors;
    }

    public function countFileLines(): int
    {
        $this->file->seek(PHP_INT_MAX);
        $rowCount = $this->file->key();

        $this->file = new SplFileObject(Storage::disk('local')->path($this->localPath), 'rb');

        return $rowCount;
    }

    public function validateData(Enumerable $chunk): Enumerable
    {
        return $chunk->map(function (array $row, $key) {
            $row = $this->mapFieldsWithHeaders($row);
            $errors = $this->validateRow($row);

            return [
                'row_number' => (int)$key + 2,
                'contents' => $row,
                'errors' => $errors,
            ];
        });
    }

    public function process(): void
    {
        Log::info("Processing import within importer {$this->import->id}");
        $this->initialize();
        Log::info("Initialized import within importer {$this->import->id}");

        $inserted = 0;
        $updated = 0;
        $failed = 0;

        try {
            Log::info("Downloading import within importer {$this->import->id}");
            $this->downloadCSV();
            Log::info("Downloaded import within importer {$this->import->id}");

            $this->import->total = $this->countFileLines();
            $this->import->started_at = now()->toDateTimeString();
            $this->import->save();

            if (!ini_get('auto_detect_line_endings')) {
                ini_set('auto_detect_line_endings', '1');
            }

            LazyCollection::make(function () {
                $this->headers = $this->file->fgetcsv($this->separator());

                while ($result = $this->file->fgetcsv($this->separator())) {
                    if (count($result) === 1 && $result[0] === null) {
                        continue;
                    }
                    yield collect($result)->map(fn($item) => trim($item))->toArray();
                }
                Log::info("Parsed import within importer {$this->import->id}");
            })
                ->chunk($this->chunkCount())
                ->each(function ($chunk) use (&$inserted, &$updated, &$failed) {
                    $validated = $this->validateData(collect($chunk));
                    $valid = $validated->filter(fn($item) => $item['errors'] === null);
                    $failed += ($validated->count() - $valid->count());
                    $inserted += $valid->count();
                    if ($validated->count()) {
                        DB::disableQueryLog();
                        try {
                            DB::transaction(function () use ($validated, $valid) {
                                $this->insertImportRows($validated);

                                if (count($valid)) {
                                    $preparedData = $this->prepareDataForInsert($valid);
                                    $this->insertIntoDatabase($preparedData);
                                    $this->insertExtras($valid);
                                }
                            });
                        } catch (\Throwable $e) {
                            throw $e;
                        }
                        DB::enableQueryLog();
                    }
                });
        } catch (\Exception $e) {
            throw $e;
        } finally {
            if ($this->localPath) {
                Storage::disk('local')->delete($this->localPath);
            }
            $this->import->inserted = $inserted;
            $this->import->updated = $updated;
            $this->import->failed = $failed;
            $this->import->completed_at = now();
            $this->import->status = ImportStatus::Completed;
            $this->import->save();
        }
    }

    protected function prepareDataForInsert(Enumerable $validData): Enumerable
    {
        return $validData
            ->map(function (array $item): array {

                return array_merge([
                    'created_at' => now()->toDateTimeString(),
                    'updated_at' => now()->toDateTimeString(),
                ], $item['contents']);
            });
    }

    protected function mapFieldsWithHeaders($record): array
    {
        $row = [];
        $columns = $this->columns();
        foreach ($record as $index => $value) {
            $header = trim($this->headers[$index]);
            if (empty($header) || !isset($columns[$header])) {
                continue;
            }
            $row[$columns[$header]['column']] = trim($value);
        }

        return $row;
    }

    public function insertExtras(Enumerable $chunk): void
    {
        //
    }

    /**
     * @throws \JsonException
     */
    public function insertImportRows(Enumerable $chunk): void
    {
        $now = Carbon::now()->toDateTimeString();
        $insert = [];
        foreach ($chunk as $record) {
            $insert[] = [
                'import_id' => $this->import->id,
                'row_number' => $record['row_number'],
                'contents' => json_encode($record['contents'], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE),
                'errors' => isset($record['errors']) ? json_encode($record['errors'], JSON_THROW_ON_ERROR) : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($insert) > 500) {
                ImportRow::insert($insert);
                $insert = [];
            }
        }
        if (count($insert) > 0) {
            ImportRow::insert($insert);
            $insert = null;
        }
    }

    protected function chunkCount(): int
    {
        return 100;
    }

    protected function separator(): string
    {
        return ',';
    }

    abstract protected function columns(): array;

    abstract public function modelClassName(): string;

    abstract public function uniqueColumns(): array;

    abstract public function hasUniqueDatabaseColumns(): bool;

    protected function notifyTo(): array
    {
        return [
            [
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
        ];
    }

    protected function notifyCC(): array
    {
        return [];
    }
}
