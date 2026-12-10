<!DOCTYPE html>
<html lang="en">
<!-- php -S localhost:8000 -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Style/admin_dashboard.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">
    <link rel=" stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Dashboard</title>
</head>

<body>
    <?php include '../components/sidebar/sidebar.php';?>
    <section class="title">
        <h1>Dashboard</h1>
    </section>

    <div class="cards">
        <div class="card">
            <span>Total Products</span>
        </div>
        <div class="card"><span>Total Orders</span></div>
        <div class="card"><span>Total Users</span></div>
        <div class="card"><span>Total Revenue</span></div>
    </div>
    <div class="details">
        <div class="chart-container">
            <h3>Sales Overview</h3>
            <canvas id="salesChart"></canvas>
        </div>
        <div class="recent-orders">
            <h3>Recent Orders</h3>
        </div>
    </div>
</body>

</html>