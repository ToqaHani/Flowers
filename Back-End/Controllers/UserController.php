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

        $allowedFields = [
            'full_name',
            'email',
            'phone',
            'address',
            'city'
        ];

        $updatedData = [];

        // Get only the fields sent from frontend
        foreach ($allowedFields as $field) {

            if (array_key_exists($field, $data)) {

                $value = trim((string) $data[$field]);

                if ($value === '') {
                    return [
                        'error' => ucfirst(str_replace('_', ' ', $field)) . ' cannot be empty'
                    ];
                }

                $updatedData[$field] = $value;
            }
        }

        // Check if there are fields to update
        if (empty($updatedData)) {
            return ['error' => 'No fields were provided for update'];
        }

        // Validate email only if email was changed
        if (isset($updatedData['email'])) {

            $updatedData['email'] = strtolower($updatedData['email']);

            if (!filter_var($updatedData['email'], FILTER_VALIDATE_EMAIL)) {
                return ['error' => 'Please enter a valid email'];
            }

            $emailExists = $this->user->emailExistsForOtherUser(
                $updatedData['email'],
                (int) $userId
            );

            if ($emailExists === null) {
                return [
                    'error' => 'Unable to verify email. Please try again'
                ];
            }

            if ($emailExists === true) {
                return [
                    'error' => 'Email is already used by another account'
                ];
            }
        }

        // Validate phone only if phone was changed
        if (
            isset($updatedData['phone']) &&
            !$this->isValidEgyptianPhone($updatedData['phone'])
        ) {
            return [
                'error' => 'Please enter a valid Egyptian phone number (11 digits)'
            ];
        }

        // Update only changed fields
        $updated = $this->user->updateProfile(
            (int) $userId,
            $updatedData
        );

        if (!$updated) {
            return ['error' => 'Failed to update profile'];
        }

        // Return updated user data
        $updatedUser = $this->user->getUserById((int) $userId);

        if (!$updatedUser) {
            return ['error' => 'Failed to retrieve updated profile'];
        }

        return $updatedUser;
    }

    // Change password
    public function changePassword($userId, $data)
    {
        if (
            filter_var($userId, FILTER_VALIDATE_INT) === false ||
            (int) $userId <= 0 ||
            !is_array($data)
        ) {
            return ['error' => 'Invalid request data'];
        }

        $currentPassword = $data['current_password'] ?? '';
        $newPassword = $data['new_password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';

        if (
            $currentPassword === '' ||
            $newPassword === '' ||
            $confirmPassword === ''
        ) {
            return ['error' => 'All password fields are required'];
        }

        if (strlen($newPassword) < 8) {
            return ['error' => 'New password must be at least 8 characters'];
        }

        if ($newPassword !== $confirmPassword) {
            return ['error' => 'New passwords do not match'];
        }

        if ($currentPassword === $newPassword) {
            return ['error' => 'New password must be different from current password'];
        }

        if (!$this->user->verifyPassword((int) $userId, $currentPassword)) {
            return ['error' => 'Current password is incorrect'];
        }

        if (!$this->user->updatePassword((int) $userId, $newPassword)) {
            return ['error' => 'Failed to change password'];
        }

        return ['success' => true];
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
    // Delete a user
public function deleteUser($userId)
{
    if (
        filter_var($userId, FILTER_VALIDATE_INT) === false ||
        (int) $userId <= 0
    ) {
        return [
            'success' => false,
            'error' => 'Invalid user ID.'
        ];
    }

    return $this->user->deleteUser((int) $userId);
}
}

?>