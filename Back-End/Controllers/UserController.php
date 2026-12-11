<?php
require_once __DIR__ . '/../Models/Users.php';

class UserController {
    private $user;

    public function __construct($db) {
        $this->user = new User($db);
    }

    public function getUsers() {
        return $this->user->getAllUsers();
    }

    public function createUser($data) {
        $fullName = trim($data['full_name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $phone = !empty(trim($data['phone'] ?? '')) ? trim($data['phone']) : null;
        $address = !empty(trim($data['address'] ?? '')) ? trim($data['address']) : null;

        $roleInput = strtolower(trim($data['role'] ?? 'customer'));
        $role = in_array($roleInput, ['admin', 'customer'], true) ? $roleInput : 'customer';

        if ($fullName === '' || $email === '' || $password === '') {
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        if ($this->user->emailExists($email)) {
            return false;
        }

        return $this->user->createUser(
            $fullName,
            $email,
            $password,
            $phone,
            $address,
            $role
        );
    }

    public function registerUser($data) {
        $fullName = trim($data['full_name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $phone = !empty(trim($data['phone'] ?? '')) ? trim($data['phone']) : null;
        $address = !empty(trim($data['address'] ?? '')) ? trim($data['address']) : null;

        if ($fullName === '' || $email === '' || $password === '') {
            return ['error' => 'Full name, email, and password are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Invalid email format'];
        }

        if ($this->user->emailExists($email)) {
            return ['error' => 'Email is already registered'];
        }

        $userId = $this->user->createUser(
            $fullName,
            $email,
            $password,
            $phone,
            $address,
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

    public function loginUser($email, $password) {
        $email = strtolower(trim($email ?? ''));
        $password = $password ?? '';

        if ($email === '' || $password === '') {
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

    public function deleteUser($userId) {
        if (!filter_var($userId, FILTER_VALIDATE_INT) || $userId <= 0) {
            return false;
        }

        return $this->user->deleteUser((int) $userId);
    }
}
?>