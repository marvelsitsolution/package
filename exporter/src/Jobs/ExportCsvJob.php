<?php

namespace SaiAshirwadInformatia\Exporter\Jobs;

use AnourValar\EloquentSerialize\Facades\EloquentSerializeFacade;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use SaiAshirwadInformatia\Exporter\Events\CSVExportReady;
use SaiAshirwadInformatia\Exporter\Mails\ExportReady;

class ExportCsvJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 895; // 14 minutes 55s

    public int $tries = 1;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        protected string $filename = '',
        protected array  $columns = [],
        protected string $query = '',
        protected string $fields = '',
        protected string $additionalData = '',
        protected array  $to = [],
        protected array  $cc = [],
        protected array  $bcc = [],
        protected string $separator = ',',
        public int       $chunk = 1000,
        public int       $userId = -1

    )
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $filename = str($this->filename . '-' . now()->toDateTimeString())->slug() . '.csv';
        $path = Storage::disk('local')->path($filename);

        try {
            File::ensureDirectoryExists(dirname($path));

            $file = fopen($path, 'wb');
            fwrite($file, "\xEF\xBB\xBF");


            fputcsv($file, $this->columns, $this->separator);

            $count = 0;

            $fields = unserialize($this->fields)->getClosure();

            $additionalData = [];
            if (!empty($this->additionalData)) {
                $additionalData = unserialize($this->additionalData)->getClosure()();
            }

            EloquentSerializeFacade::unserialize($this->query)
                ->chunk($this->chunk, function ($records) use ($file, &$count, $fields, $additionalData) {
                    foreach ($records as $record) {
                        fputcsv($file, $fields($record, $additionalData), $this->separator);
                        $count++;
                    }
                });

            fclose($file);

            Storage::disk(config('exporter.disk'))->put('exports/' . $filename, file_get_contents($path));

            Mail::to($this->to)
                ->cc($this->cc)
                ->bcc($this->bcc)
                ->queue(new ExportReady(title: $this->filename, filename: $filename, count: $count));

            if ($this->userId > 0) {
                event(new CSVExportReady(userId: $this->userId, filename: $this->filename, path: $filename));
            }

            if (!app()->environment('local') && config('queue.default') !== 'sync') {
                DeleteCsvJob::dispatch($filename, config('exporter.csv_available_for'));
            }
        } finally {
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }
}
