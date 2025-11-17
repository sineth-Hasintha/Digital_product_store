<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <title>Manage Products</title>
</head>
<body>
    <div class="admin-container">
        <h1>Manage Products</h1>
        <div class="product-form">
            <form action="add-product.php" method="POST">
                <input type="text" name="title" placeholder="Product Title" required>
                <textarea name="description" placeholder="Product Description" required></textarea>
                <input type="number" name="price" placeholder="Product Price" required>
                <input type="file" name="image" required>
                <button type="submit">Add Product</button>
            </form>
        </div>
        <div class="product-list">
            <h2>Existing Products</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- PHP code to fetch and display products from the database -->
                    <?php
                    // Include database connection
                    include_once '../../config/database.php';
                    $query = "SELECT * FROM products";
                    $result = $db->query($query);
                    while ($product = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$product['id']}</td>
                                <td>{$product['title']}</td>
                                <td>{$product['description']}</td>
                                <td>{$product['price']}</td>
                                <td>
                                    <a href='edit-product.php?id={$product['id']}'>Edit</a>
                                    <a href='delete-product.php?id={$product['id']}'>Delete</a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../../public/assets/js/main.js"></script>
</body>
</html>