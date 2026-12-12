<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.html");
    exit;
}

// Check if user is an admin
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: home.html");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Orders - Ward Store</title>
    <link rel="stylesheet" href="../Style/manage_orders.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <?php include __DIR__ . '/../components/sidebar/sidebar.php'; ?>
    <div class="container">

        <!-- المحتوى الرئيسي -->
        <main class="content">
            <h1>Manage Orders</h1>

            <!-- أزرار الفلترة والبحث -->
            <div class="top-bar">
                <div class="tabs">
                    <button class="active">All</button>
                    <button>Processing</button>
                    <button>Shipped</button>
                    <button>Delivered</button>
                </div>
                <input type="text" placeholder="Search order...">
            </div>

            <!-- جدول الأوردرات -->
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#12345</td>
                        <td>Omar Ali</td>
                        <td>Red Roses Bouquet</td>
                        <td>Apr 20, 2025</td>
                        <td>$29.99</td>
                        <td><span class="status delivered">Delivered</span></td>
                        <td><button class="btn-view">View</button></td>
                    </tr>
                    <tr>
                        <td>#12344</td>
                        <td>Abdalla Ahmed</td>
                        <td>Tulip Dream</td>
                        <td>Apr 18, 2025</td>
                        <td>$24.99</td>
                        <td><span class="status shipped">Shipped</span></td>
                        <td><button class="btn-view">View</button></td>
                    </tr>
                    <tr>
                        <td>#12343</td>
                        <td>Toqa Khaled</td>
                        <td>Mixed Happiness</td>
                        <td>Apr 15, 2025</td>
                        <td>$39.99</td>
                        <td><span class="status processing">Processing</span></td>
                        <td><button class="btn-view">View</button></td>
                    </tr>
                </tbody>
            </table>
        </main>

    </div>
    <script src="../JS/manage-orders/manage-orders.js"></script>
</body>

</html>