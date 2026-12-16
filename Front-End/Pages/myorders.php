<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?tab=login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ward - My Orders</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../bootstrap-5.3.9-dist/css/bootstrap.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Navbar CSS -->
    <link rel="stylesheet" href="../components/navbar/navbar.css">

    <!-- My Orders CSS -->
    <link rel="stylesheet" href="../Style/my_orders.css">
</head>

<body>

    <!-- Navbar -->
    <?php include '../components/navbar/navbar.php'; ?>

    <main class="orders-page">

        <!-- Orders Container -->
        <section class="orders-container">

            <div class="orders-heading">
                <div>
                    <h2>Order History</h2>
                    <p>Check the status and details of your orders.</p>
                </div>

                <a href="shop.php" class="continue-shopping">
                    <i class="fa-solid fa-arrow-left"></i>
                    Continue Shopping
                </a>
            </div>

            <!-- Status Filters -->
            <div class="status-buttons">
                <button class="status active" onclick="Filter('all')">All</button>
                <button class="status" onclick="Filter('pending')">Pending</button>
                <button class="status" onclick="Filter('shipped')">Shipped</button>
                <button class="status" onclick="Filter('delivered')">Delivered</button>
                <button class="status" onclick="Filter('cancelled')">Cancelled</button>
            </div>

            <!-- Orders Table -->
            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="ordersTable">
                    </tbody>
                </table>

            </div>

        </section>

    </main>

    <script src="../JS/myOrders/filter.js" type="module"></script>
    <script src="../JS/myOrders/viewDetails.js" type="module"></script>

</body>

</html>