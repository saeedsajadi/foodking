<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use ClearsSiteCache;

    protected $fillable = [
        'mediable_type', 'mediable_id', 'collection', 'disk', 'path', 'filename',
        'mime_type', 'size', 'width', 'height', 'dominant_color', 'alt', 'conversions', 'sort_order',
    ];

    protected $casts = [
        'conversions' => 'array',
        'size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'sort_order' => 'integer',
    ];

    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    public function url(?string $conversion = null): string
    {
        $path = $conversion && isset($this->conversions[$conversion])
            ? $this->conversions[$conversion]
            : $this->path;

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk($this->disk)->url($path);
    }

    public function dimensionsLabel(): string
    {
        return $this->width && $this->height ? $this->width.'×'.$this->height : '—';
    }
}
