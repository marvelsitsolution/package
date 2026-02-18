<?php

namespace SaiAshirwadInformatia\Core\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use SaiAshirwadInformatia\Core\Models\Media;

class MediaService
{
    public function store(string|TemporaryUploadedFile|\Livewire\TemporaryUploadedFile $file, string $directory = 'files', mixed $company = null, mixed $project = null, bool $public = true): Media
    {
        $directory .= '/' . now()->format('Y/m');

        $extension = is_object($file) ? $file->extension() : pathinfo($file, PATHINFO_EXTENSION);
        if (is_object($file)) {
            $path = $file->storePublicly($directory, 's3', $public ? 'public' : null);
            if (!Storage::disk('s3')->exists($path)) {
                Log::error('Failed to store file on S3', [
                    'directory' => $directory,
                    'path' => $path,
                    'file' => $file
                ]);
            }
        } else {
            $path = $directory . '/' . md5(uniqid('', true) . random_int(1, 10000) . time() . $extension) . '.' . $extension;
            Storage::disk('s3')->put($path, file_get_contents($file), $public ? 'public' : null);
        }

        $mediaModelClass = config('core.models.media');
        $media = new $mediaModelClass();

        if (empty($extension)) {
            $extension = pathinfo(is_object($file) ? $file->getClientOriginalName() : str($file)->basename(), PATHINFO_EXTENSION);
        }
        $media->fill([
            'name' => is_object($file) ? $file->getClientOriginalName() : str($file)->basename(),
            'path' => $path,
            'size' => Storage::disk('s3')->size($path),
            'extension' => $extension
        ]);

        $mimeModelClass = config('core.models.mime');
        $media->mime_id = $mimeModelClass::where('extension', '.' . $extension)->value('id');

        if ($company) {
            $media->company_id = is_int($company) ? $company : $company->id;
        }
        if ($project) {
            $media->project_id = is_int($project) ? $project : $project->id;
        }

        $media->save();

        return $media;
    }

    public function delete(Media|int $media): bool
    {
        $mediaModelClass = config('core.models.media');
        if (is_int($media)) {
            $media = $mediaModelClass::find($media);
        }

        if (!$media) {
            return true;
        }

        if (Storage::disk('s3')->delete($media->path)) {
            return $media->delete();
        }
        return false;
    }

    public function copy(int $id): mixed
    {
        $mediaClass = config('core.models.media');
        /** @var Media $media */
        $media = $mediaClass::find($id);

        $newMedia = $media->replicate(['created_at', 'path']);
        if (Storage::disk('s3')->exists($media->path)) {
            $newMedia->path = now()->format('Y/m/') . Str::random() . '.' . $media->extension;
            Storage::disk('s3')->copy($media->path, $newMedia->path);
        }
        $newMedia->save();

        return $newMedia;
    }
}
