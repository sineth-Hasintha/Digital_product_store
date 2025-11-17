<?php

namespace App\Controllers;

use App\Models\Product;

class ProductController
{
    public function addProduct($data)
    {
        // Logic to add a product
        $product = new Product();
        $product->title = $data['title'];
        $product->description = $data['description'];
        $product->price = $data['price'];
        $product->category = $data['category'];
        $product->save();
    }

    public function editProduct($id, $data)
    {
        // Logic to edit a product
        $product = Product::find($id);
        if ($product) {
            $product->title = $data['title'];
            $product->description = $data['description'];
            $product->price = $data['price'];
            $product->category = $data['category'];
            $product->save();
        }
    }

    public function deleteProduct($id)
    {
        // Logic to delete a product
        $product = Product::find($id);
        if ($product) {
            $product->delete();
        }
    }

    public function listProducts()
    {
        // Logic to list all products
        return Product::all();
    }
}