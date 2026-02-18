<?php

namespace SaiAshirwadInformatia\LivewireTables\Commands;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Support\Str;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'make:exportable-livewire-table')]
class MakeExportableLivewireTable extends GeneratorCommand
{
    public $signature = 'make:exportable-livewire-table {model}';

    public $description = 'Create an exportable livewire table class';

    public function handle(): int
    {
        if (parent::handle() === false && ! $this->option('force')) {
            return false;
        }

        $table =Str::studly(class_basename($this->argument('name')));

        return self::SUCCESS;
    }


    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/exportableModelTable.stub');
    }

    /**
     * Resolve the fully-qualified path to the stub.
     *
     * @param  string  $stub
     * @return string
     */
    protected function resolveStubPath($stub)
    {
        return file_exists($customPath = $this->laravel->basePath(trim($stub, '/')))
            ? $customPath
            : __DIR__.$stub;
    }

    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        $model = Str::studly($this->getNameInput());
        $namespace = '\\Http\\Livewire\\Backstage\\'.$model;
        return is_dir(app_path($namespace)) ? $rootNamespace.$namespace : $rootNamespace;
    }
}
