<?php

require_once __DIR__ . '/../Models/Message.php';

final class MessageController
{
    private $message;

    public function __construct($db)
    {
        $this->message = new Message($db);
    }

    // Send a new contact message
    public function sendMessage($name, $email, $subject, $message)
    {
        if (
            !is_string($name) ||
            !is_string($email) ||
            !is_string($subject) ||
            !is_string($message)
        ) {
            return [
                'success' => false,
                'message' => 'Invalid input data.'
            ];
        }

        $name = trim($name);
        $email = strtolower(trim($email));
        $subject = trim($subject);
        $message = trim($message);

        if (
            $name === '' ||
            $email === '' ||
            $subject === '' ||
            $message === ''
        ) {
            return [
                'success' => false,
                'message' => 'Please fill in all fields.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Please enter a valid email.'
            ];
        }

        $result = $this->message->addMessage(
            $name,
            $email,
            $subject,
            $message
        );

        if (!$result) {
            return [
                'success' => false,
                'message' => 'Failed to send message.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Message sent successfully.'
        ];
    }

    // Get all messages
    public function getAllMessages()
    {
        $result = $this->message->getAllMessages();

        if ($result === false) {
            return false;
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get message details
    public function getMessageById($id)
    {
        if (
            filter_var($id, FILTER_VALIDATE_INT) === false ||
            (int) $id <= 0
        ) {
            return false;
        }

        return $this->message->getMessageById((int) $id);
    }

    // Mark message as read
    public function markAsRead($id)
    {
        if (
            filter_var($id, FILTER_VALIDATE_INT) === false ||
            (int) $id <= 0
        ) {
            return false;
        }

        return $this->message->markAsRead((int) $id);
    }
}

?>