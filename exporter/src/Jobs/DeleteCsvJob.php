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
use SaiAshirwadInformatia\Exporter\Mails\ExportReady;

class DeleteCsvJob implements ShouldQueue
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
        protected string $path,
        protected int $delayBy = 15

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
        if (config('queue.default') === 'sync') {
            sleep(3);
        }

        if ($this->delayBy >= 15) {
            $delay = min(15, $this->delayBy);
            $this->delayBy -= 15;

            self::dispatch($this->path, $this->delayBy)->delay(now()->addMinutes($delay));
            return;
        }

        if (Storage::disk(config('exporter.disk'))->exists('exports/' . $this->path)) {
            Storage::disk(config('exporter.disk'))->delete('exports/' . $this->path);
        }
    }
}
