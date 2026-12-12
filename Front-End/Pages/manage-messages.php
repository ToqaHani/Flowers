<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.html");
    exit;
}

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

    <title>Manage Messages</title>

    <link rel="stylesheet" href="../Style/style.css">
    <link rel="stylesheet" href="../Style/manage_messages.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <?php include "../components/sidebar/sidebar.php"; ?>

    <main style="margin-left: 250px; padding: 30px;">

        <h1>Manage Messages</h1>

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
                    <!-- Messages will be loaded using JavaScript -->
                </tbody>

            </table>

        </div>

    </main>

    <script src="../JS/manage-messages/manage-messages.js"></script>

</body>

</html>