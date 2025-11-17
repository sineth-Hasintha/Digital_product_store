<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <div class="admin-dashboard">
        <header>
            <h1>Admin Dashboard</h1>
            <nav>
                <ul>
                    <li><a href="manage-products.php">Manage Products</a></li>
                    <li><a href="manage-orders.php">Manage Orders</a></li>
                    <li><a href="manage-users.php">Manage Users</a></li>
                </ul>
            </nav>
        </header>
        <main>
            <section class="dashboard-stats">
                <div class="stat">
                    <h2>Total Products</h2>
                    <p>100</p>
                </div>
                <div class="stat">
                    <h2>Total Orders</h2>
                    <p>250</p>
                </div>
                <div class="stat">
                    <h2>Total Users</h2>
                    <p>500</p>
                </div>
            </section>
            <section class="recent-activity">
                <h2>Recent Activity</h2>
                <ul>
                    <li>User John Doe placed an order for Product XYZ.</li>
                    <li>Admin Jane Smith added a new product.</li>
                    <li>User Alice Johnson updated their profile.</li>
                </ul>
            </section>
        </main>
    </div>
    <script src="../../public/assets/js/main.js"></script>
</body>
</html>