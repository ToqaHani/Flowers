<?php

class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get all users without their passwords
    public function getAllUsers()
    {
        $sql = "SELECT
                    user_id,
                    full_name,
                    email,
                    phone,
                    address,
                    role,
                    created_at
                FROM users
                ORDER BY created_at DESC";

        $result = $this->conn->query($sql);

        return $result ? $result : false;
    }

    // Get all customers without their passwords
    public function getAllCustomers()
    {
        $sql = "SELECT
                    user_id,
                    full_name,
                    email,
                    phone,
                    address,
                    role,
                    created_at
                FROM users
                WHERE role = 'customer'
                ORDER BY created_at DESC";

        $result = $this->conn->query($sql);

        return $result ? $result : false;
    }

    // Create a new user
    public function createUser(
        $fullName,
        $email,
        $password,
        $phone,
        $address,
        $role
    ) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
                    (full_name, email, password, phone, address, role)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssssss",
            $fullName,
            $email,
            $hashedPassword,
            $phone,
            $address,
            $role
        );

        $success = $stmt->execute();

        $userId = $success ? $this->conn->insert_id : false;

        $stmt->close();

        return $userId;
    }

    // Get a user by email
    public function getUserByEmail($email)
    {
        $sql = "SELECT
                    user_id,
                    full_name,
                    email,
                    password,
                    phone,
                    address,
                    role,
                    created_at
                FROM users
                WHERE email = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $email);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $user = $result ? $result->fetch_assoc() : false;

        $stmt->close();

        return $user ?: false;
    }

    // Check if an email already exists
    public function emailExists($email)
    {
        $sql = "SELECT user_id
                FROM users
                WHERE email = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $email);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $exists = $result && $result->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    // Delete a user
    public function deleteUser($userId)
    {
        $sql = "DELETE FROM users
                WHERE user_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $userId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
}

?>