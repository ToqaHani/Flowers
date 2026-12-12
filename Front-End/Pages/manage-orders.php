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

        <main class="content">

            <h1>Manage Orders</h1>

            <!-- Filter and Search -->
            <div class="top-bar">

                <div class="tabs">
                    <button class="active">All</button>
                    <button>Pending</button>
                    <button>Processing</button>
                    <button>Shipped</button>
                    <button>Delivered</button>
                    <button>Cancelled</button>
                </div>

                <input type="text" placeholder="Search order...">

            </div>

            <!-- Orders Table -->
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
                    <!-- Orders will be loaded from the database using JavaScript -->
                </tbody>

            </table>

        </main>

    </div>

    <script src="../JS/manage-orders/manage-orders.js"></script>

</body>

</html>