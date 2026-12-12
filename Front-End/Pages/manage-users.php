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
    <title>Manage Users - Bloom & Joy</title>
    <link rel="stylesheet" href="../Style/manage-users.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">
</head>

<body>
    <?php include __DIR__ . '/../components/sidebar/sidebar.php'; ?>
    <div class="container">

        <!-- المحتوى الرئيسي -->
        <main class="content">
            <h1>Manage Users</h1>

            <!-- أزرار الفلترة والبحث -->
            <div class="top-bar">
                <div class="tabs">
                    <button class="active">All Users</button>
                    <button>Customers</button>
                    <button>Admins</button>
                </div>
                <input type="text" id="searchInput" placeholder="Search user...">
            </div>

            <!-- جدول المستخدمين -->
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
        </main>

    </div>
    <script src="../JS/manage-users/manage-users.js"></script>
</body>

</html>