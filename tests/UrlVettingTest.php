<?php

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../src/lib/url.php';

class UrlVettingTest extends TestCase {

    public function testNonHttpUrl(): void {
        $this->expectException(UrlRejectedException::class);
        vet_url("file:///etc/passwd");
    }

    public function testLocalUrl(): void {
        $this->expectException(UrlRejectedException::class);
        vet_url("http://localhost");
        vet_url("http://127.0.0.1");
    }

    public function testPublicUrl(): void {
        $vet = vet_url("https://www.google.com/favicon.ico");
        $this->assertSame("www.google.com", $vet['host']);
    }
}