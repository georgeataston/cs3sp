<?php

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../src/lib/auth.php';

class UpdatePasswordValidationTest extends TestCase {

    public function testInvalidPassword(): void {
        $invalid = validate_new_password("1234567", "1234567");

        $this->assertArrayHasKey("new", $invalid);
    }

    public function testValidPassword(): void {
        $valid = validate_new_password("12345678", "12345678");

        $this->assertArrayNotHasKey("new", $valid);
        $this->assertArrayNotHasKey("confirm", $valid);
    }

    public function testPasswordMismatch(): void {
        $invalid = validate_new_password("12345678", "123456789");

        $this->assertArrayHasKey("confirm", $invalid);
    }
}