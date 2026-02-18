<?php

use Carbon\Carbon;
use Carbon\CarbonInterface;

function asset_cdn($path, $disk = null, $prefix = ''): string
{
    if ($disk === null) {
        $disk = config('sai.upload_disk');
    }
    if ($disk == 'local' && $prefix == 'public/') {
        $prefix = 'storage/';
    }

    return str(\Illuminate\Support\Facades\Storage::disk($disk)->url($prefix . $path))->replace('%5C', '/');
}

/**
 * @param int $bytes Number of bytes (eg. 25907)
 * @param int $precision [optional] Number of digits after the decimal point (eg. 1)
 * @return string Value converted with unit (eg. 25.3KB)
 */
function formatBytes($bytes, $precision = 2)
{
    $unit = ["B", "KB", "MB", "GB"];
    $exp = floor(log($bytes, 1024)) | 0;
    return round($bytes / (pow(1024, $exp)), $precision) . $unit[$exp];
}


/**
 * Convert seconds into human-readable format
 */
function secondsToWords($seconds): string
{
    return Carbon::now()->addSeconds($seconds)->diffForHumans(Carbon::now(), [
        'parts' => 4,
        'join' => ', ',
        'syntax' => CarbonInterface::DIFF_ABSOLUTE,
        'useCarbonIntervalFormat' => true,
    ]);
}

function correctName($name): string
{
    return str($name)
        ->replace('.', '. ')
        ->replace(',', ', ')
        ->squish()
        ->trim()
        ->headline();
}

function correctDoctorName($name): string
{
    return str($name)
        ->replace('Dr.', '')
        ->replace('Dr ', '')
        ->replace('DR.', '')
        ->replace('DR ', '')
        ->trim()
        ->squish()
        ->prepend('Dr. ')
        ->replace('.', '. ')
        ->replace(',', ', ')
        ->squish()
        ->trim()
        ->headline();
}
