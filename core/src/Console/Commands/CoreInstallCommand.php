<?php

namespace SaiAshirwadInformatia\Core\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;


class CoreInstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sai:core-install
    {--all : install all components Projects, Media, Jetstream, Vapor UI, Octane}
    {--media : Install only Media related modules}
    {--force : Force installation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install core command setups initial project skeleton';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $all = $this->option('all');
        $media = $this->option('media');
        $force = $this->option('force');

        if ($all) {
            $this->call('sai:core-project-install', ['--force' => $force]);
            $this->call('sai:core-media-install', ['--force' => $force]);

            $this->call('vendor:publish', ['--tag' => 'activitylog-migrations']);
            $this->call('vendor:publish', ['--tag' => 'activitylog-config']);

            if (file_exists(config_path('jetstream.php'))) {
                $this->warn('Jetstream already installed, skipping step');
            } else {
                $this->warn('Running Jetstream Installation');
                $this->call('jetstream:install', ['stack' => 'livewire']);
                $this->info('Jetstream installed successfully');
            }

            if (file_exists(config_path('vapor-ui.php'))) {
                $this->warn('Vapor UI already installed, skipping step');
            } else {
                $this->warn('Running Vapor UI Installation');
                $this->call('vapor-ui:install');
                $this->info('Vapor UI installed successfully');
            }

            if (file_exists(config_path('octane.php'))) {
                $this->warn('Octane already installed, skipping step');
            } else {
                $this->warn('Running Octane Installation');
                $this->requirePackages(['laravel/octane']);
                $this->call('octane:install', ['--server' => 'swoole', '--no-interaction']);
                $this->info('Octane installed successfully');
            }

            $this->warn('Installing Composer Packages');
            $this->requirePackages(['barryvdh/laravel-debugbar', 'barryvdh/laravel-ide-helper'], true);
            $this->requirePackages(['asantibanez/livewire-charts']);
            $this->call('vendor:publish', ['--tag' => 'livewire-charts:public']);

            $this->warn('Installing NPM packages');
            $this->installNpmPackage([
                'tailwindcss',
                'sass',
                'postcss',
                'sweetalert2',
                'choices.js',
                'flatpickr',
                'laravel-vapor',
                'laravel-vite-plugin',
                '@defstudio/vite-livewire-plugin',
                'alpinejs',
                '@codemirror/state',
                '@codemirror/view',
                '@codemirror/language',
                '@codemirror/autocomplete',
                '@codemirror/lint',
                '@codemirror/lang-css'
            ]);
            $this->info('Completed installing NPM packages');
            $this->call('vendor:publish', ['--tag' => 'core - config']);
            $this->call('vendor:publish', ['--tag' => 'core - migrations']);
        } else {
            if ($media) {
                $this->call('sai:core - media - install');
            }
        }
    }

    protected function requirePackages(array $packages, bool $dev = false)
    {
        foreach ($packages as $package) {
            $params = ['composer', 'require ', $package];
            if ($dev) {
                $params[] = '--dev';
            }
            $process = new Process($params);
            $process->setTimeout(0);
            $process->run();

            if ($process->isSuccessful()) {
                $this->info('Package "' . $package . '" installed successfully . ');
            } else {
                $this->error('Error installing package "' . $package . '" . ');
            }
        }
    }

    protected function installNpmPackage(array $packages, bool $dev = true)
    {
        foreach ($packages as $package) {
            $params = ['npm', 'install', $package];
            if ($dev) {
                $params[] = ' - D';
            }
            $process = new Process($params);
            $process->setTimeout(0);
            $process->run();

            if ($process->isSuccessful()) {
                $this->info('NPM Package "' . $package . '" installed');
            } else {
                $this->error('Error installing NPM Package "' . $package . '"');
            }
        }
    }
}
