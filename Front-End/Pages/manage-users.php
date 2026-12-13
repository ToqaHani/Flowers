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

    <title>Manage Users - Ward Store</title>

    <link rel="stylesheet" href="../Style/manage-users.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../components/sidebar/sidebar.php'; ?>

    <main class="main-content">

        <!-- Page Title -->

        <section class="title">
            <h1>Manage Users</h1>
        </section>

        <!-- Filters and Search -->

        <div class="top-bar">

            <div class="tabs">
                <button class="active">All Users</button>
                <button>Customers</button>
                <button>Admins</button>
            </div>

            <input type="text" id="searchInput" placeholder="Search user...">

        </div>

        <!-- Users Table -->

        <div class="users-table">

            <table>

                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Orders</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="usersTable">
                    <!-- Users will be loaded from database -->
                </tbody>

            </table>

        </div>

    </main>

    <script src="../JS/manage-users/manage-users.js"></script>

</body>

</html>