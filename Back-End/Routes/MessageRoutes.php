<?php

require_once __DIR__ . '/../Controllers/MessageController.php';

$messageController = new MessageController($conn);


// POST: Send a new message
if ($method === 'POST' && $action === 'sendMessage') {

    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    if (str_contains($contentType, 'application/json')) {

        $data = json_decode(file_get_contents('php://input'), true);

        if (!is_array($data)) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Invalid request data.'
            ]);

            exit;
        }

    } else {
        $data = $_POST;
    }

    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    $subject = $data['subject'] ?? '';
    $message = $data['message'] ?? '';

    $result = $messageController->sendMessage(
        $name,
        $email,
        $subject,
        $message
    );

    if (!$result['success']) {
        http_response_code(400);
    }

    echo json_encode($result);
    exit;
}


// GET: Get all messages (Admin only)
if ($method === 'GET' && $action === 'allMessages') {

    if (
        !isset($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'admin'
    ) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Forbidden.'
        ]);

        exit;
    }

    $messages = $messageController->getAllMessages();

    if ($messages === false) {
        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Failed to get messages.'
        ]);

        exit;
    }

    echo json_encode([
        'success' => true,
        'messages' => $messages
    ]);

    exit;
}


// GET: Get message details (Admin only)
if ($method === 'GET' && $action === 'messageDetails') {

    if (
        !isset($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'admin'
    ) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Forbidden.'
        ]);

        exit;
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid message ID.'
        ]);

        exit;
    }

    $message = $messageController->getMessageById($id);

    if (!$message) {
        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'Message not found.'
        ]);

        exit;
    }

    // Mark message as read
    if ($message['status'] === 'unread') {

        $result = $messageController->markAsRead($id);

        if ($result) {
            $message['status'] = 'read';
        }
    }

    echo json_encode([
        'success' => true,
        'message' => $message
    ]);

    exit;
}

?>