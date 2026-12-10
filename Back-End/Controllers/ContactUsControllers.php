<?php

require_once __DIR__ . '/../Models/Contact.php';

class ContactController {
    private $contact;

    public function __construct($db) {
        $this->contact = new Contact($db);
    }

    // Send a new message
    public function sendMessage($name, $email, $subject, $message) {
        return $this->contact->addMessage(
            $name,
            $email,
            $subject,
            $message
        );
    }

    // Get all messages
    public function getAllMessages() {
        return $this->contact->getAllMessages();
    }

    // Get message details
    public function getMessageById($id) {
        return $this->contact->getMessageById($id);
    }

    // Mark message as read
    public function markAsRead($id) {
        return $this->contact->markAsRead($id);
    }
}

?>