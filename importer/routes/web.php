<?php

use Illuminate\Support\Facades\Route;
use SaiAshirwadInformatia\Importer\Http\Controllers\ImportController;
use SaiAshirwadInformatia\Importer\Http\Controllers\Projects;

Route::middleware([
    'web', 'auth:sanctum', config('jetstream.auth_session'), 'verified',
])->prefix('backstage')->name('backstage.')->group(function () {
    Route::controller(ImportController::class)->name('imports.')->group(function () {
        Route::get('{model}/imports', 'index')->name('index');
        Route::delete('{model}/imports/{import}', 'destroy')->name('destroy');
        Route::get('{model}/imports/sample/download', 'download')->name('download');
        Route::get('{model}/imports/{import}/rows', 'show')->name('show');
    });

    Route::prefix('projects/{project}')->name('projects.imports.')
        ->controller(Projects\ImportController::class)
        ->group(function () {
            Route::get('{model}/imports', 'index')->name('index');
            Route::delete('{model}/imports/{import}', 'destroy')->name('destroy');
            Route::get('{model}/imports/sample/download', 'download')->name('download');
            Route::get('{model}/imports/{import}/rows', 'show')->name('show');
        });

});
