<?php

class Cart {
    private $userId;
    private $items = [];

    public function __construct($userId) {
        $this->userId = $userId;
    }

    public function addItem($productId, $quantity) {
        if (isset($this->items[$productId])) {
            $this->items[$productId] += $quantity;
        } else {
            $this->items[$productId] = $quantity;
        }
    }

    public function removeItem($productId) {
        if (isset($this->items[$productId])) {
            unset($this->items[$productId]);
        }
    }

    public function viewCart() {
        return $this->items;
    }

    public function clearCart() {
        $this->items = [];
    }

    public function getUserId() {
        return $this->userId;
    }
}