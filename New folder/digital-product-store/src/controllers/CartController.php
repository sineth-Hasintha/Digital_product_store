<?php

class CartController {
    private $cartModel;

    public function __construct() {
        $this->cartModel = new Cart();
    }

    public function addToCart($productId, $quantity) {
        // Logic to add product to cart
        $this->cartModel->addItem($productId, $quantity);
    }

    public function viewCart() {
        // Logic to view cart items
        return $this->cartModel->getItems();
    }

    public function checkout() {
        // Logic to process checkout
        $order = new Order();
        $order->createOrder($this->cartModel->getItems());
        $this->cartModel->clearCart();
        return $order;
    }
}