<?php

class User {
    private $id;
    private $name;
    private $email;
    private $password;

    public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_BCRYPT);
    }

    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setName($name) {
        $this->name = $name;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function verifyPassword($password) {
        return password_verify($password, $this->password);
    }

    // Database operations
    public function save() {
        // Code to save user to the database
    }

    public function update() {
        // Code to update user in the database
    }

    public function delete() {
        // Code to delete user from the database
    }

    public static function findById($id) {
        // Code to find user by ID
    }

    public static function findByEmail($email) {
        // Code to find user by email
    }
}