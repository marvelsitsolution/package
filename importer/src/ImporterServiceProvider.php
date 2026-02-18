<?php

namespace SaiAshirwadInformatia\Importer;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use SaiAshirwadInformatia\Importer\Commands\ImporterCommand;
use SaiAshirwadInformatia\Importer\Models\Import;
use SaiAshirwadInformatia\Importer\Models\ImportRow;
use SaiAshirwadInformatia\Importer\Policies\ImportPolicy;
use SaiAshirwadInformatia\Importer\Policies\ImportRowPolicy;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class ImporterServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('importer')
            ->hasConfigFile()
            ->hasViews()
            ->hasRoute('web')
            ->hasMigrations(
                'create_imports_table',
                'create_import_rows_table',
                'make_project_id_nullable_in_imports_table',
                'add_file_name_in_imports_table'
            )
            ->hasCommand(ImporterCommand::class);
        Gate::policy(Import::class, ImportPolicy::class);
        Gate::policy(ImportRow::class, ImportRowPolicy::class);

        // Get all the Livewire components in the package
        $livewireComponents = File::allFiles(__DIR__.'/Http/Livewire');

        // Loop through each Livewire component and register it
        foreach ($livewireComponents as $livewireComponent) {
            $className = 'SaiAshirwadInformatia\\Importer\\Http\\Livewire\\';
            $className .= str($livewireComponent->getRelativePathname())->replace('.php', '')->replace('/', '\\');

            $componentName = 'importer::'.str($livewireComponent->getRelativePathname())
                ->replace(['\\', '.php'], ['.', ''])
                ->snake('-')
                ->replace('.-', '.')
                ->replace('/-', '.');
            Livewire::component($componentName, $className);
        }
    }
}
