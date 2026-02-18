<?php

namespace SaiAshirwadInformatia\Core\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use SaiAshirwadInformatia\Core\Mails\BackupReady;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sai:backup-database';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Backing up database');
        $tables = Schema::getTables();

        $data = '';
        $skipTables = [
            'migrations', 'telescope_entries', 'telescope_entries_tags', 'telescope_monitoring', 'telescope_requests',
            'telescope_snapshots', 'failed_jobs', 'job_batches', 'jobs', 'sessions', 'cache', 'cache_tags',
            'cache_locks', 'cache_locks', 'cache_tags', 'cache_tags', 'cache_tags', 'cache_tags',
        ];
        foreach ($tables as $table) {
            $table = $table['name'];
            if (in_array($table, $skipTables)) {
                continue;
            }
            $method = 'chunk';
            $orderBy = 'created_at';
            if (Schema::hasColumn($table, 'id')) {
                $method = 'orderedChunkById';
                $orderBy = 'id';
            }
            $this->warn('Backing up ' . $table . ' table using ' . $method . ' method');
            $columnsMeta = [];
            DB::table($table)->orderBy($orderBy, 'asc')->$method(2000, function ($records) use (&$data, &$columnsMeta, $table) {
                $inserts = [];
                $columns = [];
                $columnsLoaded = false;
                foreach ($records as $record) {
                    $record = (array)$record;

                    $insertValues = [];
                    if (!isset($columnsMeta[$table])) {
                        $columnsMeta[$table] = collect(Schema::getColumns($table))
                            ->mapWithKeys(fn($column) => [$column['name'] => $column])
                            ->toArray();
                    }
                    if (!$columnsLoaded) {
                        foreach ($columnsMeta[$table] as $column_name => $column) {
                            if ($column_name === 'has_errors') {
                                continue;
                            }
                            $columns[] = "`$column_name`";
                        }
                        $columnsLoaded = true;
                    }

                    $nullableColumns = [
                        'int', 'int unsigned',
                        'bigint', 'bigint unsigned',
                        'tinyint', 'tinyint unsigned',
                        'smallint', 'smallint unsigned',
                        'mediumint', 'mediumint unsigned',
                        'date', 'timestamp', 'datetime', 'json',
                    ];
                    foreach ($record as $column => $value) {
                        if ($column === 'has_errors') {
                            continue;
                        }
                        if (empty($value) && in_array($columnsMeta[$table][$column]['type'], $nullableColumns)) {
                            if ($columnsMeta[$table][$column]['nullable']) {
                                $insertValues[] = 'NULL';
                            } else {
                                $insertValues[] = $columnsMeta[$table][$column]['default'] ?? "0";
                            }
                        } else {
                            $insertValues[] = "'" . addslashes($value) . "'";
                        }
                    }
                    $inserts[] = "(" . implode(", ", $insertValues) . ")";
                }
                $data .= "\nINSERT INTO `$table` (";
                $data .= "" . implode(", ", $columns) . ") VALUES \n";
                $data .= implode(",\n", $inserts) . ";\n";
            });
            $this->info('Backed up ' . $table . ' table');
        }
        $path = 'backup.sql';

        Storage::disk('local')->put($path, $data);
        $localPath = Storage::disk('local')->path($path . '.zip');
        $zipArchive = new \ZipArchive();
        $zipArchive->open($localPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zipArchive->addFile(Storage::disk('local')->path($path), $path);
        $zipArchive->close();

        Storage::disk('local')->delete($path);
        Storage::disk('s3')->put('backup/database/backup.sql.zip', Storage::disk('local')->get('backup.sql.zip'));
        Storage::disk('local')->delete($path . '.zip');

        Mail::to([
            [
                'name' => 'Rohan Sakhale',
                'email' => 'rohan@saiashirwad.com'
            ]
        ])->send(new BackupReady('backup/database/backup.sql.zip'));

        $this->info('Database backup completed');
    }
}
