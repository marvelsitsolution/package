<?php

namespace SaiAshirwadInformatia\Importer\Http\Controllers\Projects;

use Illuminate\Support\Facades\Storage;
use SaiAshirwadInformatia\Core\Models\Project;
use SaiAshirwadInformatia\Importer\Models\Import;

class ImportController extends \App\Http\Controllers\Controller
{
    public function index(Project|\App\Models\Project $project, string $model)
    {
        $className = str($model)->headline()->singular()->replace(' ', '')->prepend('App\\Models\\')->toString();
        $resourceName = str($model)->plural()->lower()->replace(' ', '-')->toString();

        return view('importer::index', compact('project', 'model', 'className', 'resourceName'));
    }

    public function show(Project|\App\Models\Project $project, string $model, Import $import)
    {
        return view('importer::show', compact('project', 'model', 'import'));
    }

    public function download(Project|\App\Models\Project $project, string $model)
    {
        $import = new Import();
        $import->project_id = $project->id;
        $importerService = str($model)->singular()->headline()->replace(' ', '')
            ->prepend('App\\Services\\')
            ->append('ImporterService')->toString();

        if (class_exists($importerService) && method_exists($importerService, 'newInstance')) {
            $service = $importerService::newInstance($import);
            $headers = $service->validHeaders();

            $file = Storage::disk('local')->path(md5(time().uniqid('', true)).'.csv');
            $fh = fopen($file, 'wb');
            fputcsv($fh, $headers);
            fclose($fh);

            return response()->download($file, $model.'.csv', [
                'Content-Type' => 'text/csv',
            ])->deleteFileAfterSend();
        }
        abort(404, 'File not found - '.$model.'.csv');
    }

    public function destroy(Project|\App\Models\Project $project, string $model, Import $import)
    {
        if (Storage::disk('s3')->exists($import->path)) {
            Storage::disk('s3')->delete($import->path);
        }
        $import->rows()->delete();
        $import->delete();

        session()->flash('success', 'Import successfully deleted!');

        return to_route('backstage.projects.imports.index', [$project, $model]);
    }
}
