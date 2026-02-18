<?php

namespace SaiAshirwadInformatia\LivewireTables;

use Livewire\Livewire;
use SaiAshirwadInformatia\LivewireTables\Livewire\DownloadCsvExport;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use SaiAshirwadInformatia\LivewireTables\Commands\MakeLivewireTable;

class LivewireTablesServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('livewire-tables')
            ->hasConfigFile()
            ->hasViews()
            ->hasCommand(MakeLivewireTable::class);
        Livewire::component('livewire-tables::download-csv-export', DownloadCsvExport::class);
    }
}
