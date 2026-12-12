<?php

namespace App\Models\Concerns;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasMedia
{
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable')->orderBy('sort_order')->orderBy('id');
    }

    public function mediaFor(string $collection)
    {
        return $this->media->where('collection', $collection)->values();
    }

    public function firstMedia(string $collection): ?Media
    {
        return $this->media->firstWhere('collection', $collection);
    }

    public function mediaUrl(string $collection, ?string $conversion = null, ?string $fallback = null): ?string
    {
        return $this->firstMedia($collection)?->url($conversion) ?? $fallback;
    }

    public function hasMedia(string $collection): bool
    {
        return $this->media->contains(fn (Media $media) => $media->collection === $collection);
    }
}
