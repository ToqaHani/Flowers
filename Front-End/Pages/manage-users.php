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

        <section class="title">
            <h1>Manage Users</h1>
        </section>

        <div class="top-bar">

            <div class="tabs">
                <button class="active">All Users</button>
                <button>Customers</button>
                <button>Admins</button>
            </div>

            <input type="text" id="searchInput" placeholder="Search user...">

        </div>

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
                    <tr>
                        <td colspan="6">Loading users...</td>
                    </tr>
                </tbody>

            </table>

        </div>

    </main>


    <!-- Delete Confirmation Popup -->

    <div class="popup-overlay" id="deleteModal">

        <div class="popup-box confirmation-box">

            <div class="popup-icon warning">
                <i class="fa-solid fa-user-xmark"></i>
            </div>

            <h2>Delete User?</h2>

            <p id="deleteMessage">
                Are you sure you want to delete this user?
            </p>

            <div class="popup-actions">

                <button type="button" class="popup-btn cancel" onclick="closeDeleteModal()">
                    Cancel
                </button>

                <button type="button" class="popup-btn delete" id="confirmDeleteBtn">
                    Delete
                </button>

            </div>

        </div>

    </div>


    <!-- Notification Popup -->

    <div class="popup-overlay" id="notificationModal">

        <div class="popup-box notification-box">

            <div class="popup-icon" id="notificationIcon">
                <i class="fa-solid fa-check"></i>
            </div>

            <h2 id="notificationTitle">Success!</h2>

            <p id="notificationMessage"></p>

            <div class="popup-actions" id="notificationActions">

                <button type="button" class="popup-btn primary" onclick="closeNotification()">
                    OK
                </button>

            </div>

        </div>

    </div>


    <script src="../JS/manage-users/manage-users.js"></script>

</body>

</html>