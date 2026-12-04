<?php
require_once __DIR__ . '/../Models/User.php';

class UserController {
    private $conn;
    private $user;

    public function __construct($db) {
        $this->conn = $db;
        $this->user = new User($db);
    }

    public function getUsers() {
        return $this->user->getAllUsers();
    }

    public function createUser($data) {
        $fullName = trim($data['full_name'] ?? '');
        $email    = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $phone    = !empty(trim($data['phone'] ?? '')) ? trim($data['phone']) : null;
        $address  = !empty(trim($data['address'] ?? '')) ? trim($data['address']) : null;

        $roleInput = strtolower(trim($data['role'] ?? 'customer'));
        $role = in_array($roleInput, ['admin', 'customer'], true) ? $roleInput : 'customer';

        if ($fullName === '' || $email === '' || $password === '') {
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

    public function deleteUser($userId) {
        if (!filter_var($userId, FILTER_VALIDATE_INT) || $userId <= 0) {
            return false;
        }
        return $this->user->deleteUser((int)$userId);
    }
}
?>