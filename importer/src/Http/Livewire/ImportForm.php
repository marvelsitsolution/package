<?php

namespace SaiAshirwadInformatia\Importer\Http\Livewire;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;
use SaiAshirwadInformatia\Core\Models\Project;
use SaiAshirwadInformatia\Importer\Importer;
use SaiAshirwadInformatia\Importer\Models\Import;

class ImportForm extends Component
{
    use WithFileUploads;

    public $file;

    public string $model = '';

    public null|Project|\App\Models\Project $project = null;

    protected function rules(): array
    {
        return [
            'file' => 'required|file|mimes:csv',
        ];
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|Factory|View|Application
    {
        return view('importer::import-form', [
            'title' => $this->title(),
        ]);
    }

    public function submit(): void
    {
        $this->validate();

        $import = new Import();
        $import->project_id = $this->project?->id ?? null;
        $import->file_name = $this->file->getClientOriginalName();
        $import->path = $this->file->store('imports', 's3');
        $import->className = $this->resourceName();
        $import->save();

        $service = $this->importerService($import);
        $missingHeaders = $service->hasValidHeaders();

        if (count($missingHeaders) > 0) {
            if (method_exists($this, 'dispatch')) {
                $this->dispatch('showMessage', 'error', 'Headers missing: ' . implode(', ', $missingHeaders));
            } else {
                $this->emit('showMessage', 'error', 'Headers missing: ' . implode(', ', $missingHeaders));
            }
            Storage::disk('s3')->delete($import->path);
            $import->delete();

            return;
        }

        $service->queue();
        if (method_exists($this, 'dispatch')) {
            $this->dispatch('showMessage', 'success', 'Imported added successfully, you will be notified once completed!');
        } else {
            $this->emit('showMessage', 'success', 'Imported added successfully, you will be notified once completed!');
        }
    }

    protected function title(): string
    {
        return str($this->resourceName())->classBasename()->headline();
    }

    protected function resourceName(): string
    {
        return str($this->model)->singular()->headline()->squish()->replace(' ', '')->prepend('App\\Models\\')->toString();
    }

    protected function importerService(Import $import): Importer
    {
        $service = str($this->model)->singular()->headline()->squish()->replace(' ', '')->prepend('App\\Services\\')->append('ImporterService')->toString();

        return $service::newInstance($import);
    }
}
