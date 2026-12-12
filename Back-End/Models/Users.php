<?php

class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get all users without passwords
    public function getAllUsers()
    {
        $sql = "SELECT
                    users.user_id,
                    users.full_name,
                    users.email,
                    users.phone,
                    users.address,
                    users.role,
                    users.created_at,
                    (
                        SELECT COUNT(*)
                        FROM orders
                        WHERE orders.user_id = users.user_id
                    ) AS orders_count
                FROM users
                ORDER BY users.created_at DESC";

        $result = $this->conn->query($sql);

        return $result ?: false;
    }

    // Get all customers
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

        return $result ?: false;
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

        if ($hashedPassword === false) {
            return false;
        }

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

    // Get a user by ID (without password)
    public function getUserById($userId)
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
                WHERE user_id = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $userId);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $user = $result ? $result->fetch_assoc() : false;

        $stmt->close();

        return $user ?: false;
    }

    // Get a user by email (includes password for login verification)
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

    // Check if email exists
    public function emailExists($email)
    {
        $sql = "SELECT user_id
                FROM users
                WHERE email = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $email);

        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }

        $result = $stmt->get_result();

        $exists = $result && $result->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    // Check email excluding the current user
    public function emailExistsForOtherUser($email, $userId)
    {
        $sql = "SELECT user_id
                FROM users
                WHERE email = ? AND user_id != ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("si", $email, $userId);

        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }

        $result = $stmt->get_result();

        $exists = $result && $result->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    // Update user profile
    public function updateProfile(
        $userId,
        $fullName,
        $email,
        $phone,
        $address
    ) {
        $sql = "UPDATE users
                SET full_name = ?,
                    email = ?,
                    phone = ?,
                    address = ?
                WHERE user_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssssi",
            $fullName,
            $email,
            $phone,
            $address,
            $userId
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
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