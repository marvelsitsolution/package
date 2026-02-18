<?php

namespace SaiAshirwadInformatia\Exporter\Http\Controllers\Backstage;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExportController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function download(Request $request)
    {
        try {
            $filename = decrypt($request->query('filename'));

            if (!Storage::disk(config('exporter.disk'))->exists('exports/' . $filename)) {
                abort(404, 'Export not found');
            }

            $url = Storage::disk(config('exporter.disk'))->temporaryUrl(
                'exports/' . $filename,
                now()->addMinutes(2)
            );
            return redirect($url);
        } catch (DecryptException $e) {
            abort(403, 'Bad Request');
        }
    }
}
