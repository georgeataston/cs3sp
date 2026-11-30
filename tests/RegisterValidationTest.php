<?php

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../src/lib/auth.php';

class RegisterValidationTest extends TestCase {

    public function testInvalidUsernameLenghts(): void {
        $short = validate_register("ab", "test@test.com", "test");
        $long = validate_register("abcdefghijklmnopq", "test@test.com", "test");

        $this->assertArrayHasKey("username", $short);
        $this->assertArrayHasKey("username", $long);
    }

    public function testminMaxUsernameLenghts(): void {
        $min = validate_register("abc", "test@test.com", "test");
        $max = validate_register("abcdefghijklmnop", "test@test.com", "test");

        $this->assertArrayNotHasKey("username", $min);
        $this->assertArrayNotHasKey("username", $max);
    }

    public function testInvalidEmail(): void {
        $tooLong = validate_register("abc", 
        "aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa@outlook.com",
        "test");

        $missingAt = validate_register("abc", "test.com", "test");

        $this->assertArrayHasKey("email", $tooLong);
        $this->assertArrayHasKey("email", $missingAt);
    }

    public function testValidEmail(): void {
        $valid = validate_register("abc", "test@test.com", "test");

        $this->assertArrayNotHasKey("email", $valid);
    }

    public function testInvalidPassword(): void {
        $invalid = validate_register("test", "test@test.com", "1234567");

        $this->assertArrayHasKey("password", $invalid);
    }

    public function testValidPassword(): void {
        $valid = validate_register("test", "test@test.com", "12345678");

        $this->assertArrayNotHasKey("password", $valid);
    }
}