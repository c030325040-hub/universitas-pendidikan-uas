<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaUrl
{
    /**
     * Disk used for uploaded media.
     *
     * Local development uses the public disk so files are served through storage:link.
     * When FILESYSTEM_DISK points to a cloud disk (e.g. s3/media), that disk is used.
     */
    public static function disk(): string
    {
        $default = config('filesystems.default', 'public');

        return in_array($default, ['local', 'public'], true) ? 'public' : $default;
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        // Bundled static assets in public/ (e.g. /images/..., /files/...).
        if (Str::startsWith($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        if (Str::startsWith($path, ['images/', 'files/'])) {
            return asset($path);
        }

        return Storage::disk(static::disk())->url($path);
    }
}
