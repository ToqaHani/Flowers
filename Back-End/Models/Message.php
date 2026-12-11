<?php

class Message
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Add new contact message
    public function addMessage($name, $email, $subject, $message)
    {
        $sql = "INSERT INTO messages (name, email, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }


    // Get all contact messages
    public function getAllMessages()
    {
        $sql = "SELECT *
                FROM messages
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $stmt->close();

        if (!$result) {
            return false;
        }

        return $result;
    }


    // Get one message by its ID
    public function getMessageById($messageId)
    {
        $sql = "SELECT *
                FROM messages
                WHERE message_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $messageId);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $message = $result->fetch_assoc();

        $stmt->close();

        return $message ?: false;
    }


    // Mark message as read
    public function markAsRead($messageId)
    {
        $sql = "UPDATE messages
                SET status = 'read'
                WHERE message_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $messageId);

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }
}

?>