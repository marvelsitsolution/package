<?php

namespace SaiAshirwadInformatia\Exporter;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use SaiAshirwadInformatia\Exporter\Commands\ExporterCommand;

class ExporterServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('exporter')
            ->hasConfigFile()
            ->hasViews()
            ->hasRoute('web');
    }
}
