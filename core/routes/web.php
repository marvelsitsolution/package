<?php

use Illuminate\Support\Facades\Route;
use SaiAshirwadInformatia\Core\Http\Controllers\ActivationController;
use SaiAshirwadInformatia\Core\Http\Controllers\Backstage\BackupController;
use SaiAshirwadInformatia\Core\Http\Controllers\Backstage\LoginLogsController;

Route::middleware(['web'])->group(function () {
    Route::view('/support', 'core::support')->name('support');
    Route::view('/support/{group}', 'core::support')->name('support');
    Route::view('/terms-condition', 'core::terms')->name('terms');
    Route::view('/privacy-policy', 'core::privacy')->name('privacy');
});

Route::middleware([
    'web',
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->prefix('backstage')->name('backstage.')->group(function () {
    Route::get('/download/backup/{path}', [BackupController::class, 'download'])->name('download.backup');

    Route::get('/users/{user}/login-logs', [LoginLogsController::class, 'index'])->name('users.login-logs.index');
    Route::get('/users/failed-logins', [LoginLogsController::class, 'failedLogins'])->name('users.failed-logins.index');
    Route::get('/users/lockout-logins', [LoginLogsController::class, 'lockoutLogins'])->name('users.lockout-logins.index');
    if (config('core.controllers.support')) {
        Route::resource('supports', config('core.controllers.support'))->only(['index']);
        Route::post('/supports/{support}/toggle', [config('core.controllers.support'), 'toggle'])->name('supports.toggle');
    }
    if (config('core.controllers.users')) {
        Route::resource('users', config('core.controllers.users'))->except(['store', 'update']);
    }
    if (config('core.controllers.mime')) {
        Route::resource('mime', config('core.controllers.mime'))->except(['store', 'update']);
    }
    if (config('core.controllers.companies')) {
        Route::resource('companies', config('core.controllers.companies'))->except(['store', 'update']);
    }
    if (config('core.controllers.industries')) {
        Route::resource('industries', config('core.controllers.industries'))->except(['store', 'update']);
    }
    if (config('core.controllers.groups')) {
        Route::resource('groups', config('core.controllers.groups'))->except(['store', 'update']);
    }
    if (config('core.controllers.media')) {
        Route::resource('media', config('core.controllers.media'))->only(['index', 'destroy']);
    }
    if (config('core.controllers.user_agents')) {
        Route::resource('user-agents', config('core.controllers.user_agents'))->only(['index', 'show', 'destroy']);
    }
    if (config('core.controllers.ip_addresses')) {
        Route::resource('ip-addresses', config('core.controllers.ip_addresses'))->only(['index', 'show', 'destroy']);
    }
    if (config('core.controllers.logs')) {
        Route::get('logs/{log_name}', [config('core.controllers.logs'), 'index'])->name('logs.index');
        Route::get('projects/{project}/logs/{log_name}', [config('core.controllers.logs'), 'project'])->name('logs.project');
    }

    if (config('core.modules.projects')) {
        Route::get('projects/{project}/activate', [config('core.controllers.projects'), 'activate'])->name('projects.activate');
        Route::get('projects/{project}/toggle', [config('core.controllers.projects'), 'toggle'])->name('projects.toggle');
        Route::resource('projects', config('core.controllers.projects'))->except(['store', 'update']);
    }
    try {
        Route::impersonate();
    } catch (\Exception $e) {
        //dd($e->getMessage());
    }
});

Route::middleware(['web', 'guest'])
    ->controller(ActivationController::class)
    ->name('backstage.register.')->group(function () {
        Route::get('/new/registration/{token}', 'index')->name('index');
        Route::post('/new/registration/{token}', 'store')->name('store');

    });

