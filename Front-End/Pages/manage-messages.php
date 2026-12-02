<?php

require_once "../../Back-End/Config/db.php";

$sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages</title>

    <link rel="stylesheet" href="../Style/style.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">
    <link rel="stylesheet" href="../Style/manage-messages.css">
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
                            <?= htmlspecialchars($message['status']) ?>
                        </td>
                        <td>
                            <a href="view-message.php?id=<?= $message['id'] ?>">
                                View
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>
        </div>

    </main>


</body>

</html>