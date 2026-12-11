<?php

require_once __DIR__ . '/../Models/Users.php';

class UserController
{
    private $user;

    public function __construct($db)
    {
        $this->user = new User($db);
    }

    // Get all users
    public function getUsers()
    {
        return $this->user->getAllUsers();
    }

    // Create a user (Admin operation)
    public function createUser($data)
    {
        if (!is_array($data)) {
            return false;
        }

        $fullName = trim($data['full_name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');

        $roleInput = strtolower(trim($data['role'] ?? 'customer'));

        if (
            $fullName === '' ||
            $email === '' ||
            $password === ''
        ) {
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        if (strlen($password) < 8) {
            return false;
        }

        if (!in_array($roleInput, ['admin', 'customer'], true)) {
            return false;
        }

        $exists = $this->user->emailExists($email);

        if ($exists === true) {
            return false;
        }

        $userId = $this->user->createUser(
            $fullName,
            $email,
            $password,
            $phone !== '' ? $phone : null,
            $address !== '' ? $address : null,
            $roleInput
        );

        return $userId;
    }

    // Register a new customer
    public function registerUser($data)
    {
        if (!is_array($data)) {
            return ['error' => 'Invalid request data'];
        }

        $fullName = trim($data['full_name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');

        if (
            $fullName === '' ||
            $email === '' ||
            $password === ''
        ) {
            return ['error' => 'Full name, email, and password are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Invalid email format'];
        }

        if (strlen($password) < 8) {
            return ['error' => 'Password must be at least 8 characters'];
        }

        $exists = $this->user->emailExists($email);

        if ($exists === true) {
            return ['error' => 'Email is already registered'];
        }

        $userId = $this->user->createUser(
            $fullName,
            $email,
            $password,
            $phone !== '' ? $phone : null,
            $address !== '' ? $address : null,
            'customer'
        );

        if (!$userId) {
            return ['error' => 'Failed to register user'];
        }

        return [
            'user_id' => $userId,
            'role' => 'customer'
        ];
    }

    // Login
    public function loginUser($email, $password)
    {
        $email = strtolower(trim($email ?? ''));
        $password = $password ?? '';

        if ($email === '' || $password === '') {
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $userRow = $this->user->getUserByEmail($email);

        if (!$userRow) {
            return false;
        }

        if (!password_verify($password, $userRow['password'])) {
            return false;
        }

        unset($userRow['password']);

        return $userRow;
    }

    // Delete a user
    public function deleteUser($userId)
    {
        if (
            !filter_var($userId, FILTER_VALIDATE_INT) ||
            $userId <= 0
        ) {
            return false;
        }

        return $this->user->deleteUser((int) $userId);
    }
}

?>