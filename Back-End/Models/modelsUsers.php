<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllUsers() {
        $sql = "SELECT user_id, full_name, email, phone, address, role, created_at FROM users";
        $result = $this->conn->query($sql);
        return $result ? $result : false;
    }

    public function createUser($fullName, $email, $password, $phone, $address, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (full_name, email, password, phone, address, role)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssssss", $fullName, $email, $hashedPassword, $phone, $address, $role);

        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }


    public function getUserByEmail($email) {
    $sql = "SELECT user_id, full_name, email, password, phone, address, role, created_at
            FROM users WHERE email = ? LIMIT 1";
    $stmt = $this->conn->prepare($sql);
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("s", $email);
    if (!$stmt->execute()) {
        return false;
    }

    $result = $stmt->get_result();
    return $result ? $result->fetch_assoc() : false;
}

public function emailExists($email) {
    $sql = "SELECT user_id FROM users WHERE email = ? LIMIT 1";
    $stmt = $this->conn->prepare($sql);
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("s", $email);
    if (!$stmt->execute()) {
        return false;
    }

    $result = $stmt->get_result();
    return ($result && $result->num_rows > 0);
}

    public function deleteUser($userId) {
        $sql = "DELETE FROM users WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $userId);
        return $stmt->execute();
    }
}
?>
