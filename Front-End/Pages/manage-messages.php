<?php

require_once "../../Back-End/Config/database.php";
require_once "../../Back-End/Controllers/MessageController.php";

$message = new Message($conn);

$result = $message->getAllMessages();

$messages = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages</title>

    <link rel="stylesheet" href="../Style/style.css">
    <link rel="stylesheet" href="../Style/manage_messages.css ">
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


                    <?php foreach ($messages as $message): ?>

                    <tr>
                        <td><?= htmlspecialchars($message['name']) ?></td>

                        <td><?= htmlspecialchars($message['email']) ?></td>

                        <td><?= htmlspecialchars($message['subject']) ?></td>

                        <td><?= date('Y-m-d', strtotime($message['created_at'])) ?></td>

                        <td>
                            <a href="view-message.php?id=<?= $message['id'] ?>">
                                View
                            </a>
                        </td>

                        <td>
                            <?= htmlspecialchars($message['status']) ?>
                        </td>
                    </tr>

                    <?php endforeach; ?>


                </tbody>

            </table>
        </div>

    </main>


</body>

</html>