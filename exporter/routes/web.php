<?php
use Illuminate\Support\Facades\Route;
use SaiAshirwadInformatia\Exporter\Http\Controllers\Backstage\ExportController;

Route::get('/export-download', [ExportController::class, 'download'])->name('export.download');