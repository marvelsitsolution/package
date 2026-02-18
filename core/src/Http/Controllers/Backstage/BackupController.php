<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use Illuminate\Support\Facades\Storage;
use SaiAshirwadInformatia\Core\Http\Controllers\Controller;
use SaiAshirwadInformatia\Core\Models\Company;

class BackupController extends Controller
{
    public function download(string $path)
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            abort(403, 'Not authorized');
        }
        $path = base64_decode($path);

        if (!Storage::disk('s3')->exists($path)) {
            abort(404, 'File not found');
        }

        return redirect(Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(5)));
    }
}
