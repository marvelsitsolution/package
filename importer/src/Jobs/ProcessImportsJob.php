<?php

namespace SaiAshirwadInformatia\Importer\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use SaiAshirwadInformatia\Importer\Importer;
use SaiAshirwadInformatia\Importer\Mails\ImportCompleted;
use SaiAshirwadInformatia\Importer\Mails\ImportFailed;
use SaiAshirwadInformatia\Importer\Models\Import;

class ProcessImportsJob implements ShouldQueue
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
        protected Import $import,
        protected string $className,
        protected array  $to = [],
        protected array  $cc = []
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
        Log::info("Processing import {$this->import->id}");
        try {
            /** @var Importer $service */
            $className = $this->className;
            $service = $className::newInstance($this->import);
            $service->process();
            Log::info("Import {$this->import->id} processed successfully");
            Mail::to($this->to)->cc($this->cc)->send(new ImportCompleted($this->import));
            Log::info("Import {$this->import->id} completed email sent");
        } catch (\Exception $e) {
            Log::error("Import {$this->import->id} failed: {$e->getMessage()}");
            Mail::to($this->to)->cc($this->cc)->send(new ImportFailed($this->import, $e->getMessage()));
            Log::info("Import {$this->import->id} failed email sent");
            throw $e;
        }
    }
}
