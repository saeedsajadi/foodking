<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Redirect;
use Illuminate\Validation\ValidationException;

class QrAddress
{
    public const RESERVED = [
        '/', '/admin', '/products', '/contact', '/media', '/storage', '/q', '/sitemap.xml',
        '/robots.txt', '/up', '/build', '/fonts', '/images', '/favicon.ico', '/apple-icon.png',
        '/icon.svg', '/placeholder.svg',
    ];

    public function normalize(string $value, ?int $ignoreProductId = null): string
    {
        $value = trim($value);

        if ($value === '') {
            throw ValidationException::withMessages(['qr_path' => 'Enter the address printed in the QR code.']);
        }

        if (preg_match('#^https?://#i', $value)) {
            $parts = parse_url($value);
            if (! empty($parts['query']) || ! empty($parts['fragment'])) {
                throw ValidationException::withMessages(['qr_path' => 'The QR address must not contain a query string or fragment.']);
            }
            $value = $parts['path'] ?? '';
        }

        $value = rawurldecode($value);
        $value = strtolower($value);
        $value = '/'.trim($value, '/');

        if (str_contains($value, '..')) {
            throw ValidationException::withMessages(['qr_path' => 'The QR address cannot contain “..”.']);
        }

        if (strlen($value) > 255) {
            throw ValidationException::withMessages(['qr_path' => 'The QR address must be 255 characters or fewer.']);
        }

        if (in_array($value, self::RESERVED, true)) {
            throw ValidationException::withMessages(['qr_path' => 'That path is reserved by the site. Choose a unique QR path such as /q/yourcode.']);
        }

        if ($this->isReservedPrefix($value)) {
            throw ValidationException::withMessages(['qr_path' => 'That path is reserved by the site. Choose a unique QR path such as /q/yourcode.']);
        }

        $query = Product::query()->where('qr_path', $value);
        if ($ignoreProductId) {
            $query->whereKeyNot($ignoreProductId);
        }
        if ($query->exists()) {
            throw ValidationException::withMessages(['qr_path' => 'Another product already uses that QR address.']);
        }

        if (Redirect::query()->where('from_path', $value)->exists()) {
            throw ValidationException::withMessages(['qr_path' => 'That path is already used by a redirect.']);
        }

        return $value;
    }

    public function normalizeRequestPath(string $path): string
    {
        $path = rawurldecode($path);
        $path = strtolower($path);

        return '/'.trim($path, '/');
    }

    public function isReservedPrefix(string $path): bool
    {
        if ($path === '/q') {
            return true;
        }

        foreach (['/admin', '/products', '/contact', '/media', '/storage', '/build', '/fonts', '/images'] as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }

    public function qrPathForCode(string $code): string
    {
        return '/q/'.strtolower(trim($code, '/'));
    }

    public function absolute(?string $path): ?string
    {
        return $path ? url($path) : null;
    }
}
