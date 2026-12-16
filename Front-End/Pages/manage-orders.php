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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Orders - Ward Store</title>

    <link rel="stylesheet" href="../Style/manage_orders.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

    <?php include __DIR__ . '/../components/sidebar/sidebar.php'; ?>

    <main class="main-content">

        <!-- Page Title -->

        <section class="title">
            <h1>Manage Orders</h1>
        </section>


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

        <div class="orders-table">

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

        </div>

    </main>


    <!-- Order Details Pop-up -->

    <div class="details-overlay" id="orderDetailsModal">

        <div class="details-modal">

            <button class="details-close" onclick="closeOrderDetails()">
                &times;
            </button>

            <div class="details-header">
                <div class="details-icon">
                    <i class="fa-solid fa-receipt"></i>
                </div>

                <h2>Order Details</h2>

                <p id="detailsOrderNumber"></p>
            </div>

            <div id="orderDetailsContent" class="details-body"></div>

            <button class="details-ok-btn" onclick="closeOrderDetails()">
                Close
            </button>

        </div>

    </div>


    <!-- Notification Pop-up -->

    <div class="notification-overlay" id="notificationModal">

        <div class="notification-box">

            <div class="notification-icon" id="notificationIcon">
                <i class="fa-solid fa-check"></i>
            </div>

            <h2 id="notificationTitle">Success!</h2>

            <p id="notificationMessage"></p>

            <div class="notification-actions" id="notificationActions">

                <button type="button" class="notification-btn primary" onclick="closeNotification()">
                    OK
                </button>

            </div>

        </div>

    </div>


    <script src="../JS/manage-orders/manage-orders.js"></script>

</body>

</html>