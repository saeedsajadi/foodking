<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function storeUpload(UploadedFile $file, string $collection, ?string $alt = null, int $sortOrder = 0): Media
    {
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $extension = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/avif' => 'avif',
            default => 'jpg',
        };

        $directory = 'media/'.now()->format('Y/m');
        $basename = Str::random(24);
        $path = $file->storeAs($directory, $basename.'.'.$extension, 'public');

        [$width, $height] = @getimagesize($file->getRealPath()) ?: [null, null];

        $media = Media::query()->create([
            'collection' => $collection,
            'disk' => 'public',
            'path' => $path,
            'filename' => $file->getClientOriginalName(),
            'mime_type' => $mime,
            'size' => $file->getSize() ?: 0,
            'width' => $width,
            'height' => $height,
            'alt' => $alt,
            'sort_order' => $sortOrder,
            'conversions' => $this->makeConversions($path),
        ]);

        return $media;
    }

    public function copySeedFile(string $sourceRelative, string $collection, ?string $alt = null, int $sortOrder = 0): ?Media
    {
        $source = public_path($sourceRelative);
        if (! is_file($source)) {
            return null;
        }

        $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION)) ?: 'jpg';
        $directory = 'media/seed';
        $filename = Str::slug(pathinfo($source, PATHINFO_FILENAME)).'-'.substr(md5($source), 0, 8).'.'.$extension;
        $path = $directory.'/'.$filename;

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents($source));
        }

        [$width, $height] = @getimagesize($source) ?: [null, null];

        return Media::query()->create([
            'collection' => $collection,
            'disk' => 'public',
            'path' => $path,
            'filename' => basename($source),
            'mime_type' => mime_content_type($source) ?: null,
            'size' => filesize($source) ?: 0,
            'width' => $width,
            'height' => $height,
            'alt' => $alt,
            'sort_order' => $sortOrder,
            'conversions' => $this->makeConversions($path),
        ]);
    }

    public function replace(Media $media, UploadedFile $file, ?string $alt = null): Media
    {
        $oldDisk = $media->disk;
        $oldPath = $media->path;
        $oldConversions = $media->conversions ?? [];

        $new = $this->storeUpload($file, $media->collection, $alt, $media->sort_order);
        $new->mediable_type = $media->mediable_type;
        $new->mediable_id = $media->mediable_id;
        $new->save();

        $media->delete();
        $this->deleteFiles($oldDisk, $oldPath, $oldConversions);

        return $new;
    }

    public function delete(Media $media): void
    {
        $this->deleteFiles($media->disk, $media->path, $media->conversions ?? []);
        $media->delete();
    }

    protected function deleteFiles(string $disk, string $path, array $conversions = []): void
    {
        $paths = array_filter(array_merge([$path], array_values($conversions)));
        foreach ($paths as $file) {
            if (Storage::disk($disk)->exists($file)) {
                Storage::disk($disk)->delete($file);
            }
        }
    }

    protected function makeConversions(string $path): ?array
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $absolute = Storage::disk('public')->path($path);
        $source = @imagecreatefromstring(@file_get_contents($absolute));
        if (! $source) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $directory = dirname($path);
        $basename = pathinfo($path, PATHINFO_FILENAME);
        $conversions = [];

        foreach (['thumb' => 320, 'card' => 900, 'web' => 2000] as $name => $maxWidth) {
            $targetWidth = min($width, $maxWidth);
            $targetHeight = (int) round($height * ($targetWidth / $width));
            $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

            $conversionPath = $directory.'/'.$basename.'-'.$name.'.webp';
            $absoluteConversion = Storage::disk('public')->path($conversionPath);
            if (! is_dir(dirname($absoluteConversion))) {
                mkdir(dirname($absoluteConversion), 0775, true);
            }
            if (function_exists('imagewebp') && @imagewebp($canvas, $absoluteConversion, 82)) {
                $conversions[$name] = $conversionPath;
            }
            imagedestroy($canvas);
        }

        imagedestroy($source);

        return $conversions ?: null;
    }
}
