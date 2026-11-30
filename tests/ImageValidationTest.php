<?php

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../src/lib/image.php';

class ImageValidationTest extends TestCase {

    public function testMaliciousImage(): void {
        $result = getImageType("<script>alert(1);</script>");

        $this->assertNull($result);
    }

    public function testSgvRejection(): void {
        $result = getImageType('<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1);</script></svg>');

        $this->assertNull($result);
    }

    public function testValidPng(): void {
        $result = getImageType(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));

        $this->assertEquals('image/png', $result);
    }
}