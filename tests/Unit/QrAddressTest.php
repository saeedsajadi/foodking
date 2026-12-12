<?php

namespace Tests\Unit;

use App\Services\QrAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class QrAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_normalizes_paths_and_full_urls(): void
    {
        $qr = app(QrAddress::class);

        $this->assertSame('/scan/abc', $qr->normalize('/SCAN/ABC/'));
        $this->assertSame('/scan/abc', $qr->normalize('https://foodking.example/scan/abc'));
    }

    public function test_reserved_and_traversal_paths_are_rejected(): void
    {
        $qr = app(QrAddress::class);

        foreach (['/admin', '/products/x', '/', '/scan/../secret'] as $path) {
            try {
                $qr->normalize($path);
                $this->fail('Expected rejection for '.$path);
            } catch (ValidationException) {
                $this->assertTrue(true);
            }
        }
    }
}
