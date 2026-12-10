<?php

require_once "../../Back-End/Config/database.php";
require_once "../../Back-End/Controllers/ContactController.php";

$contactController = new ContactController($conn);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid message ID");
}

$message = $contactController->getMessageById($id);

if (!$message) {
    die("Message not found");
}

if ($message['status'] == 'Unread') {
    $contactController->markAsRead($id);
    $message['status'] = 'Read';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message</title>

    <link rel="stylesheet" href="../Style/style.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">
    <link rel="stylesheet" href="../Style/view_message.css">
</head>

<body>

    <?php include "../components/sidebar/sidebar.php"; ?>

    <main class="message-details">

        <h1>Message Details</h1>

        <div class="message-card">

            <div class="message-info">
                <strong>Name</strong>
                <?= htmlspecialchars($message['name']) ?>
            </div>

            <div class="message-info">
                <strong>Email</strong>
                <?= htmlspecialchars($message['email']) ?>
            </div>

            <div class="message-info">
                <strong>Subject</strong>
                <?= htmlspecialchars($message['subject']) ?>
            </div>

            <div class="message-info">
                <strong>Date</strong>
                <?= htmlspecialchars($message['created_at']) ?>
            </div>

            <div class="message-info">
                <strong>Message</strong>
                <div class="message-content">
                    <?= nl2br(htmlspecialchars($message['message'])) ?>
                </div>
            </div>

            <a href="manage-messages.php" class="back-button">
                Back to Messages
            </a>

        </div>

    </main>

</body>

</html>