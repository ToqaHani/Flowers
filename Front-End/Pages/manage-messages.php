<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../Pages/auth.php?tab=login");
    exit;
}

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

    <title>Ward - Manage Messages</title>

    <link rel="stylesheet" href="../Style/manage_messages.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <?php include "../components/sidebar/sidebar.php"; ?>

    <main class="main-content">

        <section class="title">
            <h1>Manage Messages</h1>
        </section>

        <!-- Message Status Filters -->

        <div class="message-filters">

            <button class="active" data-status="all">All</button>

            <button data-status="unread">Unread</button>

            <button data-status="read">Read</button>

        </div>


        <!-- Messages Table -->

        <div class="messages-table">

            <table>

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="6">Loading messages...</td>
                    </tr>
                </tbody>

            </table>

        </div>

    </main>


    <!-- Message Details Popup -->

    <div class="popup-overlay" id="messageDetailsModal">

        <div class="popup-box details-box">

            <div class="popup-header">

                <div>
                    <h2>Message Details</h2>
                    <p>View customer message</p>
                </div>

                <button type="button" class="close-popup" onclick="closeMessageDetails()">

                    <i class="fa-solid fa-xmark"></i>

                </button>

            </div>


            <div class="message-details-content" id="messageDetailsContent">

                <!-- Message details will appear here -->

            </div>


            <div class="popup-footer">

                <button type="button" class="popup-btn primary" onclick="closeMessageDetails()">

                    Close

                </button>

            </div>

        </div>

    </div>


    <!-- Notification Popup -->

    <div class="popup-overlay" id="notificationModal">

        <div class="popup-box notification-box">

            <div class="notification-icon" id="notificationIcon">

                <i class="fa-solid fa-check"></i>

            </div>

            <h2 id="notificationTitle">Success!</h2>

            <p id="notificationMessage"></p>

            <button type="button" class="popup-btn primary" onclick="closeNotification()">

                OK

            </button>

        </div>

    </div>


    <script src="../JS/manage-messages/manage-messages.js"></script>

</body>

</html>