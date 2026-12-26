<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\MediaUrl;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesFileUploads
{
    protected function storeUploadedFile(?UploadedFile $file, string $directory): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store($directory, MediaUrl::disk());
    }

    protected function deleteUploadedFile(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        $normalized = ltrim($path, '/');

        if (str_starts_with($normalized, 'files/') || str_starts_with($normalized, 'images/')) {
            return;
        }

        $disk = MediaUrl::disk();

        if (Storage::disk($disk)->exists($normalized)) {
            Storage::disk($disk)->delete($normalized);

            return;
        }

        if ($disk !== 'public' && Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
