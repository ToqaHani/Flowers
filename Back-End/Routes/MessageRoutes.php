<?php

require_once __DIR__ . '/../Controllers/ContactController.php';

$contactController = new ContactController($conn);

if ($method === 'POST' && $action === 'sendMessage') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Please fill in all fields.'
        ]);
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Please enter a valid email.'
        ]);
    } else {
        $result = $contactController->sendMessage(
            $name,
            $email,
            $subject,
            $message
        );

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Your message has been sent successfully!'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Something went wrong.'
            ]);
        }
    }

} elseif ($method === 'GET' && $action === 'allMessages') {

    $result = $contactController->getAllMessages();

    if ($result) {
        $messages = [];

        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }

        echo json_encode([
            'success' => true,
            'messages' => $messages
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to get messages.'
        ]);
    }

} elseif ($method === 'GET' && $action === 'messageDetails') {

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid message ID.'
        ]);
    } else {
        $message = $contactController->getMessageById($id);

        if ($message) {
            if ($message['status'] === 'Unread') {
                $contactController->markAsRead($id);
                $message['status'] = 'Read';
            }

            echo json_encode([
                'success' => true,
                'message' => $message
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Message not found.'
            ]);
        }
    }
}

?>