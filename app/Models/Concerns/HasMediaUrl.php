<?php

namespace App\Models\Concerns;

use App\Support\MediaUrl;

trait HasMediaUrl
{
    public function getImageUrlAttribute(): ?string
    {
        return MediaUrl::url($this->image_path ?? null);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return MediaUrl::url($this->photo_path ?? null);
    }
}
