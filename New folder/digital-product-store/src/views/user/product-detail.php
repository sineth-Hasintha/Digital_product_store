<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    <title>Product Detail</title>
</head>
<body>
    <div class="container">
        <?php
        // Assuming $product is fetched from the database
        // Example: $product = Product::find($productId);
        ?>
        <div class="product-detail">
            <h1><?php echo htmlspecialchars($product->title); ?></h1>
            <img src="<?php echo htmlspecialchars($product->image_url); ?>" alt="<?php echo htmlspecialchars($product->title); ?>">
            <p><?php echo htmlspecialchars($product->description); ?></p>
            <p>Price: $<?php echo number_format($product->price, 2); ?></p>
            <form action="/cart/add" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product->id; ?>">
                <button type="submit">Add to Cart</button>
            </form>
        </div>
    </div>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <div class="product-image" style="height: 400px;">
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <div class="col-md-6">
                <h1>Product Title</h1>
                <p class="text-muted">Product description goes here</p>
                <h3 class="product-price">$99.99</h3>
                <button class="btn btn-primary btn-lg">Add to Cart</button>
                <a href="index.php?page=products" class="btn btn-secondary btn-lg">Back</a>
            </div>
        </div>
    </div>
    <script src="/assets/js/main.js"></script>
</body>
</html>