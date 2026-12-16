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
                    users.city,
                    users.role,
                    users.created_at,
                    (
                        SELECT COUNT(*)
                        FROM orders
                        WHERE orders.user_id = users.user_id
                    ) AS orders_count
                FROM users
                ORDER BY users.created_at DESC";

        return $this->conn->query($sql) ?: false;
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
                    city,
                    role,
                    created_at
                FROM users
                WHERE role = 'customer'
                ORDER BY created_at DESC";

        return $this->conn->query($sql) ?: false;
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

    // Get a user by ID without password
    public function getUserById($userId)
    {
        $sql = "SELECT
                    user_id,
                    full_name,
                    email,
                    phone,
                    address,
                    city,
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

    // Get a user by email (includes password for login)
    public function getUserByEmail($email)
    {
        $sql = "SELECT
                    user_id,
                    full_name,
                    email,
                    password,
                    phone,
                    address,
                    city,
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

    // Check email excluding current user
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

    // Update selected profile fields only
    public function updateProfile($userId, $data)
    {
        $allowedFields = [
            'full_name',
            'email',
            'phone',
            'address',
            'city'
        ];

        $setParts = [];
        $values = [];
        $types = '';

        // Build UPDATE query dynamically
        foreach ($allowedFields as $field) {

            if (array_key_exists($field, $data)) {

                $setParts[] = "$field = ?";
                $values[] = $data[$field];
                $types .= 's';
            }
        }

        // Nothing to update
        if (empty($setParts)) {
            return false;
        }

        $sql = "UPDATE users
                SET " . implode(', ', $setParts) . "
                WHERE user_id = ?";

        // Add user ID
        $types .= 'i';
        $values[] = $userId;

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param($types, ...$values);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    // Verify current password
    public function verifyPassword($userId, $currentPassword)
    {
        $sql = "SELECT password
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

        if (!$user) {
            return false;
        }

        return password_verify($currentPassword, $user['password']);
    }

    // Update password
    public function updatePassword($userId, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        if ($hashedPassword === false) {
            return false;
        }

        $sql = "UPDATE users
                SET password = ?
                WHERE user_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $hashedPassword, $userId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    // Delete a user
    // Delete a user
public function deleteUser($userId)
{
    try {

        $this->conn->begin_transaction();

        // Get user role
        $sql = "SELECT role
                FROM users
                WHERE user_id = ?
                FOR UPDATE";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if (!$user) {

            $this->conn->rollback();

            return [
                'success' => false,
                'error' => 'User not found.'
            ];
        }

        // Prevent deleting admin accounts
        if ($user['role'] === 'admin') {

            $this->conn->rollback();

            return [
                'success' => false,
                'error' => 'Admin accounts cannot be deleted.'
            ];
        }

        // Check existing orders
        $sql = "SELECT COUNT(*) AS orders_count
                FROM orders
                WHERE user_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        if ((int) $row['orders_count'] > 0) {

            $this->conn->rollback();

            return [
                'success' => false,
                'error' => 'This user cannot be deleted because they have existing orders.'
            ];
        }

        // Delete customer
        $sql = "DELETE FROM users
                WHERE user_id = ? AND role = 'customer'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);

        $success = $stmt->execute();

        $stmt->close();

        if (!$success) {

            $this->conn->rollback();

            return [
                'success' => false,
                'error' => 'Failed to delete user.'
            ];
        }

        $this->conn->commit();

        return [
            'success' => true
        ];

    } catch (Throwable $e) {

        $this->conn->rollback();

        error_log("Delete User Error: " . $e->getMessage());

        return [
            'success' => false,
            'error' => 'Unable to delete user. Please try again.'
        ];
    }
}
}

?>