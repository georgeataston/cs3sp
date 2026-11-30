<?php

function validate_register($username, $email, $password): array {
    $errors = [];

    if (strlen($username) < 3 || strlen($username) > 16) {
        $errors['username'] = "Username must be between 3 and 16 characters.";
    }

    if (strlen($email) > 100 || !preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
        $errors['email'] = "Email must be valid and be less than 100 characters.";
    }

    if (strlen($password) < 8) {
        $errors['password'] = "Password must be greater than 7 characters.";
    }

    return $errors;
}

function validate_new_password($new, $confirm): array {
    $errors = [];
    if ($new !== $confirm) {
        $errors['confirm'] = "Password does not match.";
    }

    if (strlen($new) < 8) {
        $errors['new'] = "Password must be greater than 7 characters.";
    }

    return $errors;
}