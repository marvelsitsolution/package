<?php

namespace SaiAshirwadInformatia\Importer\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use SaiAshirwadInformatia\Importer\Models\Import;

class ImportController extends \App\Http\Controllers\Controller
{
    public function index(string $model)
    {
        $className = str($model)->headline()->singular()->replace(' ', '')->prepend('App\\Models\\')->toString();
        $resourceName = str($model)->plural()->lower()->replace(' ', '-')->toString();

        return view('importer::index', compact('model', 'className', 'resourceName'));
    }

    public function show(string $model, Import $import)
    {
        return view('importer::show', compact('model', 'import'));
    }

    public function download(string $model)
    {
        $import = new Import();

        $importerService = str($model)->singular()->headline()->replace(' ', '')
            ->prepend('App\\Services\\')
            ->append('ImporterService')->toString();

        if (class_exists($importerService) && method_exists($importerService, 'newInstance')) {
            $service = $importerService::newInstance($import);
            $headers = $service->validHeaders();

            $file = Storage::disk('local')->path(md5(time() . uniqid('', true)) . '.csv');
            $fh = fopen($file, 'wb');
            fputcsv($fh, $headers);
            fclose($fh);

            return response()->download($file, $model . '.csv', [
                'Content-Type' => 'text/csv',
            ])->deleteFileAfterSend();
        }
        abort(404, 'File not found - ' . $model . '.csv');
    }

    public function destroy(string $model, Import $import)
    {
        if (Storage::disk('s3')->exists($import->path)) {
            Storage::disk('s3')->delete($import->path);
        }
        $import->rows()->delete();
        $import->delete();

        session()->flash('success', 'Import successfully deleted!');

        return to_route('backstage.imports.index', [$model]);
    }
}
