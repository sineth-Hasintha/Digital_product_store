<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    <title>Your Cart</title>
</head>
<body>
    <div class="container">
        <h1>Your Shopping Cart</h1>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Assuming $cartItems is an array of items in the cart
                foreach ($cartItems as $item) {
                    echo "<tr>
                            <td>{$item['product_name']}</td>
                            <td>{$item['price']}</td>
                            <td>{$item['quantity']}</td>
                            <td>" . ($item['price'] * $item['quantity']) . "</td>
                            <td><a href='remove.php?id={$item['id']}'>Remove</a></td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
        <div class="cart-summary">
            <h2>Cart Summary</h2>
            <p>Total Amount: <?php echo $totalAmount; ?></p>
            <a href="checkout.php" class="btn">Proceed to Checkout</a>
        </div>
    </div>
    <div class="container my-5">
        <h1 class="mb-4">Shopping Cart</h1>
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted text-center">Your cart is empty</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">Order Summary</div>
                    <div class="card-body">
                        <p>Subtotal: <strong>$0.00</strong></p>
                        <p>Tax: <strong>$0.00</strong></p>
                        <h5>Total: <strong>$0.00</strong></h5>
                        <a href="index.php?page=checkout" class="btn btn-primary w-100">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/assets/js/main.js"></script>
</body>
</html>