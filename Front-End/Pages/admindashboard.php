<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Pages/auth.php?tab=login");
    exit;
}

// Check if user is an admin
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: ../Pages/home.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../Style/admin_dashboard.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <title>Ward - Dashboard</title>
</head>

<body>

    <?php include __DIR__ . '/../components/sidebar/sidebar.php'; ?>

    <section class="title">
        <h1>Dashboard</h1>
    </section>

    <div class="cards">

        <div class="card">
            <span>Total Products</span>
            <h2 id="totalProducts">0</h2>
        </div>

        <div class="card">
            <span>Total Orders</span>
            <h2 id="totalOrders">0</h2>
        </div>

        <div class="card">
            <span>Total Users</span>
            <h2 id="totalUsers">0</h2>
        </div>

        <div class="card">
            <span>Total Revenue</span>
            <h2 id="totalRevenue">0</h2>
        </div>

    </div>

    <div class="details">

        <div class="chart-container">
            <h3>Sales Overview</h3>
            <canvas id="salesChart"></canvas>
        </div>

        <div class="recent-orders">
            <h3>Recent Orders</h3>

            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="recentOrdersTable">
                </tbody>
            </table>
        </div>

    </div>

    <script src="../JS/Dashboard/dashboard.js"></script>
    <script src="../JS/myprofile-auth/auth.js"></script>

</body>

</html>