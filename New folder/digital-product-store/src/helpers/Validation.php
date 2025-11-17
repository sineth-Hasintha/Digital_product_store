<?php

class Validation {
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validatePassword($password) {
        return strlen($password) >= 8 && preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password) && preg_match('/[0-9]/', $password);
    }

    public static function validateRequired($value) {
        return !empty(trim($value));
    }

    public static function validateProductData($data) {
        return isset($data['title']) && self::validateRequired($data['title']) &&
               isset($data['description']) && self::validateRequired($data['description']) &&
               isset($data['price']) && is_numeric($data['price']) && $data['price'] > 0;
    }
}