<?php

namespace SaiAshirwadInformatia\Core\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CoreProjectInstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sai:core-project-install {--force : Force install }';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install core project skeleton';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $force = $this->option('force');
        $migrations = [
            'create_industries_table.php.stub',
            'create_companies_table.php.stub',
            'create_projects_table.php.stub',
            'create_features_table.php.stub'
        ];
        foreach ($migrations as $migration) {
            $sourcePath = __DIR__ . '/../../../database/migrations/' . $migration;
            $file = '2023_06_01_09_00_00' . str_replace('.stub', '', $migration);
            $destinationPath = database_path('migrations/' . $file);

            if (file_exists($destinationPath) && !$force) {
                $this->warn('Migration exists: ' . $migration);
                continue;
            }

            file_put_contents($destinationPath, file_get_contents($sourcePath));
        }

        $this->info('Migrations published for industries, companies, projects');
    }

}
