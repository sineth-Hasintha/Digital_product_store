<?php

class Order {
    private $id;
    private $userId;
    private $productIds;
    private $totalAmount;
    private $status;

    public function __construct($userId, $productIds, $totalAmount, $status = 'pending') {
        $this->userId = $userId;
        $this->productIds = $productIds;
        $this->totalAmount = $totalAmount;
        $this->status = $status;
    }

    public function getId() {
        return $this->id;
    }

    public function getUserId() {
        return $this->userId;
    }

    public function getProductIds() {
        return $this->productIds;
    }

    public function getTotalAmount() {
        return $this->totalAmount;
    }

    public function getStatus() {
        return $this->status;
    }

    public function setStatus($status) {
        $this->status = $status;
    }

    public function save() {
        // Code to save the order to the database
    }

    public static function find($id) {
        // Code to find an order by its ID
    }

    public static function all() {
        // Code to retrieve all orders
    }

    public static function delete($id) {
        // Code to delete an order by its ID
    }
}