<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    <title>Product Listing</title>
</head>
<body>
    <header>
        <h1>Product Listing</h1>
        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="checkout.php">Checkout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section id="product-filters">
            <h2>Filters</h2>
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Search products...">
                <select name="category">
                    <option value="">All Categories</option>
                    <!-- Add categories dynamically -->
                </select>
                <button type="submit">Apply Filters</button>
            </form>
        </section>
        <section id="product-list">
            <h2>Available Products</h2>
            <div class="products">
                <?php
                // Assuming $products is an array of product data fetched from the database
                foreach ($products as $product) {
                    echo '<div class="product-item">';
                    echo '<h3>' . htmlspecialchars($product['title']) . '</h3>';
                    echo '<p>' . htmlspecialchars($product['description']) . '</p>';
                    echo '<p>Price: $' . htmlspecialchars($product['price']) . '</p>';
                    echo '<a href="product-detail.php?id=' . htmlspecialchars($product['id']) . '">View Details</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Digital Product Store</p>
    </footer>
    <script src="/assets/js/main.js"></script>
</body>
</html>