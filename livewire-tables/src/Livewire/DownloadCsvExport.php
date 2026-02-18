<?php

namespace SaiAshirwadInformatia\LivewireTables\Livewire;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class DownloadCsvExport extends Component
{
    public null|\App\Models\Project|\SaiAshirwadInformatia\Core\Models\Project $project = null;

    public function render()
    {
        return view('livewire-tables::download-csv-export');
    }

    protected function getListeners()
    {
        return [
            'echo:csv-export-ready-' . auth()->user()->id . ',\SaiAshirwadInformatia\Exporter\Events\CSVExportReady' => 'download',
        ];
    }

    public function download($event)
    {
        if (method_exists($this, 'dispatch')) {
            $this->dispatch('downloaded');
            $this->dispatch('showMessage', 'success', 'Export downloaded successfully!');
        } else {
            $this->emit('downloaded');
            $this->emit('showMessage', 'success', 'Export downloaded successfully!');
        }

        if (
            Storage::disk('s3')->size('exports/' . $event['path']) > 0
            && Storage::disk('s3')->size('exports/' . $event['path']) / 1024 / 1024 > 4
        ) {
            $zip = new \ZipArchive();
            $zipFilename = $event['filename'] . '.zip';
            $zipFilePath = storage_path('app/' . $zipFilename);
            if ($zip->open($zipFilePath, \ZipArchive::CREATE)) {
                $zip->addFromString($event['filename'] . '.csv', Storage::disk('s3')->get('exports/' . $event['path']));
                $zip->close();

                // check if zip file size more than 5mb then show error
                if (filesize($zipFilePath) / 1024 / 1024 > 5) {
                    if (method_exists($this, 'dispatch')) {
                        $this->dispatch('showMessage', 'error', 'Export file size is more than 5MB, please check email for downloading!.');
                    } else {
                        $this->emit('showMessage', 'error', 'Export file size is more than 5MB, please check email for downloading!.');
                    }
                    return;
                }

                return response()->download($zipFilePath, $zipFilename, [
                    'Content-Type' => 'application/zip'
                ]);
            }
            return Storage::disk('s3')->download('exports/' . $event['path'], $event['filename'], [
                'Content-Type' => 'text/csv'
            ]);
        }

        return Storage::disk('s3')->download('exports/' . $event['path'], $event['filename'], [
            'Content-Type' => 'text/csv'
        ]);
    }
}
