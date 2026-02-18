<?php

namespace SaiAshirwadInformatia\Importer\Commands;

use Illuminate\Console\Command;

class ImporterCommand extends Command
{
    public $signature = 'importer';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
