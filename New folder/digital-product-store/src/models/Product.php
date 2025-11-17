<?php

class Product {
    private $id;
    private $title;
    private $description;
    private $price;
    private $category;

    public function __construct($id, $title, $description, $price, $category) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->price = $price;
        $this->category = $category;
    }

    public function getId() {
        return $this->id;
    }

    public function getTitle() {
        return $this->title;
    }

    public function getDescription() {
        return $this->description;
    }

    public function getPrice() {
        return $this->price;
    }

    public function getCategory() {
        return $this->category;
    }

    public function save() {
        // Code to save the product to the database
    }

    public function update() {
        // Code to update the product in the database
    }

    public function delete() {
        // Code to delete the product from the database
    }

    public static function find($id) {
        // Code to find a product by its ID
    }

    public static function all() {
        // Code to retrieve all products from the database
    }
}