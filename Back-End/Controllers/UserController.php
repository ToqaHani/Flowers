<?php

require_once __DIR__ . '/../Models/Users.php';

class UserController
{
    private $user;

    public function __construct($db)
    {
        $this->user = new User($db);
    }

    // Validate Egyptian phone number
    private function isValidEgyptianPhone($phone)
    {
        return preg_match('/^01[0125][0-9]{8}$/', $phone) === 1;
    }

    // Get all users
    public function getUsers()
    {
        return $this->user->getAllUsers();
    }

    // Get logged-in user's profile
    public function getProfile($userId)
    {
        if (
            filter_var($userId, FILTER_VALIDATE_INT) === false ||
            (int) $userId <= 0
        ) {
            return false;
        }

        return $this->user->getUserById((int) $userId);
    }

    // Update logged-in user's profile
    public function updateProfile($userId, $data)
    {
        if (
            filter_var($userId, FILTER_VALIDATE_INT) === false ||
            (int) $userId <= 0 ||
            !is_array($data)
        ) {
            return ['error' => 'Invalid request data'];
        }

        $fullName = trim($data['full_name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');

        if (
            $fullName === '' ||
            $email === '' ||
            $phone === '' ||
            $address === ''
        ) {
            return ['error' => 'All profile fields are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Please enter a valid email'];
        }

        if (!$this->isValidEgyptianPhone($phone)) {
            return [
                'error' => 'Please enter a valid Egyptian phone number (11 digits)'
            ];
        }

        $emailExists = $this->user->emailExistsForOtherUser(
            $email,
            (int) $userId
        );

        if ($emailExists === null) {
            return ['error' => 'Unable to verify email. Please try again'];
        }

        if ($emailExists === true) {
            return ['error' => 'Email is already used by another account'];
        }

        $updated = $this->user->updateProfile(
            (int) $userId,
            $fullName,
            $email,
            $phone,
            $address
        );

        if (!$updated) {
            return ['error' => 'Failed to update profile'];
        }

        $updatedUser = $this->user->getUserById((int) $userId);

        if (!$updatedUser) {
            return ['error' => 'Failed to retrieve updated profile'];
        }

        return $updatedUser;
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

        if ($phone !== '' && !$this->isValidEgyptianPhone($phone)) {
            return false;
        }

        $exists = $this->user->emailExists($email);

        if ($exists === null || $exists === true) {
            return false;
        }

        return $this->user->createUser(
            $fullName,
            $email,
            $password,
            $phone !== '' ? $phone : null,
            $address !== '' ? $address : null,
            $roleInput
        );
    }

    // Register a new user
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
            return [
                'error' => 'Full name, email, and password are required'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Please enter a valid email'];
        }

        if (strlen($password) < 8) {
            return ['error' => 'Password must be at least 8 characters'];
        }

        if ($phone !== '' && !$this->isValidEgyptianPhone($phone)) {
            return [
                'error' => 'Please enter a valid Egyptian phone number (11 digits)'
            ];
        }

        $exists = $this->user->emailExists($email);

        if ($exists === null) {
            return [
                'error' => 'Unable to verify email. Please try again'
            ];
        }

        if ($exists === true) {
            return ['error' => 'Email is already registered'];
        }

        // Determine user role
        $role = ($email === 'admin@gmail.com') ? 'admin' : 'customer';

        $userId = $this->user->createUser(
            $fullName,
            $email,
            $password,
            $phone !== '' ? $phone : null,
            $address !== '' ? $address : null,
            $role
        );

        if (!$userId) {
            return ['error' => 'Failed to register user'];
        }

        return [
            'user_id' => $userId,
            'role' => $role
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
            filter_var($userId, FILTER_VALIDATE_INT) === false ||
            (int) $userId <= 0
        ) {
            return false;
        }

        return $this->user->deleteUser((int) $userId);
    }
}
