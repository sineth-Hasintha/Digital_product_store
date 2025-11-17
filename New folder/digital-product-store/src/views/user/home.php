<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    <title>Home - Digital Product Store</title>
</head>
<body>
    <header>
        <h1>Welcome to the Digital Product Store</h1>
        <nav>
            <ul>
                <li><a href="/user/home.php">Home</a></li>
                <li><a href="/user/products.php">Products</a></li>
                <li><a href="/user/cart.php">Cart</a></li>
                <li><a href="/user/checkout.php">Checkout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <!-- Hero Section -->
        <div class="hero">
            <div class="container">
                <h1>Welcome to YBT Digital</h1>
                <p>Discover Premium Digital Products</p>
                <a href="index.php?page=products" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i> Explore Products
                </a>
            </div>
        </div>

        <!-- Featured Products -->
        <section class="container py-5">
            <h2 class="text-center mb-5">Featured Products</h2>
            <div class="row g-4">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="product-card">
                            <div class="product-image">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="product-info p-3">
                                <h5>Product <?php echo $i; ?></h5>
                                <p class="text-muted">High-quality digital product</p>
                                <p class="product-price">$<?php echo $i * 10; ?>.00</p>
                                <a href="index.php?page=product-detail&id=<?php echo $i; ?>" class="btn btn-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Digital Product Store. All rights reserved.</p>
    </footer>
    <script src="/assets/js/main.js"></script>
</body>
</html>