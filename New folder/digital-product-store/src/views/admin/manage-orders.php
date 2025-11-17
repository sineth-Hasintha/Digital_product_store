<?php
// manage-orders.php

require_once '../../config/database.php';
require_once '../../models/Order.php';

$database = new Database();
$db = $database->getConnection();

$order = new Order($db);

$stmt = $order->getAllOrders();
$num = $stmt->rowCount();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/responsive.css">
    <title>Manage Orders</title>
</head>
<body>
    <div class="container">
        <h1>Manage Orders</h1>
        <?php if($num > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>User ID</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['userId']; ?></td>
                            <td><?php echo $row['totalAmount']; ?></td>
                            <td><?php echo $row['status']; ?></td>
                            <td>
                                <a href="view-order.php?id=<?php echo $row['id']; ?>">View</a>
                                <a href="process-order.php?id=<?php echo $row['id']; ?>">Process</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>
</body>
</html>