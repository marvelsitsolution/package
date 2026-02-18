<?php

namespace SaiAshirwadInformatia\Core;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use Lab404\Impersonate\Events\LeaveImpersonation;
use Lab404\Impersonate\Events\TakeImpersonation;
use Livewire\Livewire;
use Illuminate\Support\Facades\File;
use SaiAshirwadInformatia\Core\Console\Commands\BackupDatabase;
use SaiAshirwadInformatia\Core\Console\Commands\CoreInstallCommand;
use SaiAshirwadInformatia\Core\Console\Commands\CoreMediaInstallCommand;
use SaiAshirwadInformatia\Core\Console\Commands\CoreProjectInstallCommand;
use SaiAshirwadInformatia\Core\Listeners\FailedLoginListener;
use SaiAshirwadInformatia\Core\Listeners\LockedOutListener;
use SaiAshirwadInformatia\Core\Listeners\SuccessfullyLoggedInListener;
use SaiAshirwadInformatia\Core\Services\Facades\Agent;
use SaiAshirwadInformatia\Core\Services\IpService;
use SaiAshirwadInformatia\Core\Services\UserAgentService;
use SaiAshirwadInformatia\Core\Services\WatiService;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class CoreServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('core')
            ->hasTranslations()
            ->hasConfigFile()
            ->hasViews()
            ->hasRoute('web')
            ->hasMigrations([
                'add_index_media_table',
                'add_mobile_column_in_users_table',
                'add_ott_column_in_users_table',
                'add_role_column_in_users_table',
                'create_companies_table',
                'create_features_table',
                'create_groups_table',
                'create_industries_table',
                'create_media_table',
                'create_mimes_table',
                'create_projects_table',
                'add_group_id_column_in_users_table',
                'add_group_id_column_in_projects_table',
                'add_expires_at_column_in_projects_table',
                'create_ip_addresses_table',
                'create_user_agents_table',
                'create_login_logs_table',
                'drop_device_columns_form_user_agents_table',
                'add_whatsapp_opt_in_column_to_users_table',
                'add_account_manager_columns_to_groups_table',
                'add_support_column_in_groups_table',
                'add_wati_column_in_groups_table',
                'create_supports_table',
            ])
            ->hasCommands([
                CoreInstallCommand::class,
                CoreProjectInstallCommand::class,
                CoreMediaInstallCommand::class,
                BackupDatabase::class
            ]);

        // Get all the Livewire components in the package
        $livewireComponents = File::allFiles(__DIR__ . '/Livewire');

        // Loop through each Livewire component and register it
        foreach ($livewireComponents as $livewireComponent) {
            $className = 'SaiAshirwadInformatia\\Core\\Livewire\\';
            $className .= str($livewireComponent->getRelativePathname())->replace('.php', '')->replace('/', '\\');

            $componentName = 'core::' . str($livewireComponent->getRelativePathname())
                    ->replace(['\\', '.php'], ['.', ''])
                    ->snake('-')
                    ->replace('.-', '.')
                    ->replace('/-', '.');
            if (class_exists(Livewire::class)) {
                try {
                    Livewire::component($componentName, $className);
                } catch (\Exception $e) {
                    // Do nothing
                }
            }
        }

        Gate::policy(config('core.models.media'), config('core.policies.media'));

        $routeBinds = [
            'company', 'project', 'industry', 'user', 'user_agent', 'ip_address', 'group',
            'media', 'mime', 'support'
        ];

        foreach ($routeBinds as $bind) {
            if (!config('core.models.' . $bind) || !class_exists(config('core.models.' . $bind))) {
                continue;
            }
            Gate::policy(config('core.models.' . $bind), config('core.policies.' . $bind));
            Route::bind($bind, function ($value, \Illuminate\Routing\Route $field) use ($bind) {
                if (is_string($value)) {
                    try {
                        return config('core.models.' . $bind)::fromHashOrFail($value);
                    } catch (ModelNotFoundException $e) {

                    }
                    return config('core.models.' . $bind)::where($field->bindingFieldFor($bind) ?? 'id', $value)->firstOrFail();
                } elseif (is_int($value)) {
                    if (config('core.models.' . $bind)) {
                        return config('core.models.' . $bind)::findOrFail($value);
                    }
                }
                return $value;
            });
        }

        Gate::before(function (\App\Models\User $user, string $ability) {
            if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
                return true;
            }
        });

        Gate::define('viewTelescope', fn($user) => method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin());

        Event::listen(function (TakeImpersonation $event) {
            session()->put([
                'password_hash_sanctum' => $event->impersonated->getAuthPassword(),
            ]);
        });

        if (class_exists(LeaveImpersonation::class)) {
            Event::listen(function (LeaveImpersonation $event) {
                session()->remove('password_hash_web');
                session()->put([
                    'password_hash_sanctum' => $event->impersonator->getAuthPassword(),
                ]);
                Auth::setUser($event->impersonator);
            });
        }

        Event::listen(Login::class, SuccessfullyLoggedInListener::class);
        Event::listen(Failed::class, FailedLoginListener::class);
        Event::listen(Lockout::class, LockedOutListener::class);

        $this->app->singleton('ip-service', fn() => new IpService());
        $this->app->singleton('user-agent-service', fn() => new UserAgentService());
        $this->app->singleton('wati', fn() => new WatiService());

        $this->loadMigrationsFrom(__DIR__ . '/../database/seeders');
    }
}
