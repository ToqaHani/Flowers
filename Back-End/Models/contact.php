<?php

class Contact {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Add new contact message
    public function addMessage($name, $email, $subject, $message) {
        $sql = "INSERT INTO contact_messages (name, email, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        return $stmt->execute();
    }

    // Get all contact messages
    public function getAllMessages() {
        $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        if ($stmt->execute()) {
            return $stmt->get_result();
        }

        return false;
    }

    // Get one message by its ID
    public function getMessageById($id) {
        $sql = "SELECT * FROM contact_messages WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        }

        return false;
    }

    // Mark message as read
    public function markAsRead($id) {
        $sql = "UPDATE contact_messages SET status = 'Read' WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}

?>