<?php

require_once __DIR__ . '/../Controllers/UserController.php';

$userController = new UserController($conn);


// GET: Get all users
if ($method === 'GET' && $action === 'getUsers') {

    if (
        !isset($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'admin'
    ) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    $users = $userController->getUsers();

    if ($users === false) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch users']);
        exit;
    }

    $usersArray = [];

    while ($row = $users->fetch_assoc()) {
        $usersArray[] = $row;
    }

    echo json_encode($usersArray);
    exit;
}


// POST: Create a new user
if ($method === 'POST' && $action === 'createUser') {

    if (
        !isset($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'admin'
    ) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data) || empty($data)) {
        $data = $_POST;
    }

    if (empty($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    $userId = $userController->createUser($data);

    if (!$userId) {
        http_response_code(400);
        echo json_encode(['error' => 'Failed to create user']);
        exit;
    }

    http_response_code(201);

    echo json_encode([
        'message' => 'User created successfully',
        'user_id' => $userId
    ]);

    exit;
}


// POST: Delete a user
// POST: Delete a user
if ($method === 'POST' && $action === 'deleteUser') {

    // Check admin authorization
    if (
        !isset($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'admin'
    ) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'error' => 'Forbidden.'
        ]);

        exit;
    }

    // Read request data
    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        $data = [];
    }

    $userId = $data['user_id']
        ?? ($_POST['user_id'] ?? ($_GET['user_id'] ?? null));

    $userId = filter_var($userId, FILTER_VALIDATE_INT);

    // Validate user ID
    if ($userId === false || $userId === null || $userId <= 0) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'error' => 'Invalid user ID.'
        ]);

        exit;
    }

    // Prevent deleting logged-in admin
    if ((int) $userId === (int) $_SESSION['user_id']) {

        http_response_code(403);

        echo json_encode([
            'success' => false,
            'error' => 'You cannot delete your own account.'
        ]);

        exit;
    }

    // Delete user
    $result = $userController->deleteUser($userId);

    if (!$result['success']) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'error' => $result['error']
        ]);

        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'User deleted successfully.'
    ]);

    exit;
}

// POST: Register a new customer
if ($method === 'POST' && $action === 'register') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data) || empty($data)) {
        $data = $_POST;
    }

    $result = $userController->registerUser($data);

    if (isset($result['error'])) {
        http_response_code(400);
        echo json_encode(['error' => $result['error']]);
        exit;
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $result['user_id'];
    $_SESSION['full_name'] = $data['full_name'] ?? '';
    $_SESSION['user_role'] = $result['role'];

    http_response_code(201);

    echo json_encode([
        'message' => 'Registered successfully',
        'user_id' => $result['user_id'],
        'role' => $result['role']
    ]);

    exit;
}


// POST: Login
if ($method === 'POST' && $action === 'login') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data) || empty($data)) {
        $data = $_POST;
    }

    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    $loggedInUser = $userController->loginUser($email, $password);

    if (!$loggedInUser) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid email or password']);
        exit;
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $loggedInUser['user_id'];
    $_SESSION['full_name'] = $loggedInUser['full_name'];
    $_SESSION['user_role'] = $loggedInUser['role'];

    echo json_encode([
        'message' => 'Login successful',
        'user' => $loggedInUser
    ]);

    exit;
}


// GET: Get logged-in user's profile
if ($method === 'GET' && $action === 'myProfile') {

    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Please login first']);
        exit;
    }

    $profile = $userController->getProfile($_SESSION['user_id']);

    if (!$profile) {
        http_response_code(404);
        echo json_encode(['error' => 'User profile not found']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'user' => $profile
    ]);

    exit;
}


// POST: Update logged-in user's profile
if ($method === 'POST' && $action === 'updateProfile') {

    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Please login first']);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    $result = $userController->updateProfile(
        $_SESSION['user_id'],
        $data
    );

    if (isset($result['error'])) {
        http_response_code(400);
        echo json_encode(['error' => $result['error']]);
        exit;
    }

    $_SESSION['full_name'] = $result['full_name'];

    echo json_encode([
        'success' => true,
        'message' => 'Profile updated successfully',
        'user' => $result
    ]);

    exit;
}


// POST: Change logged-in user's password
if ($method === 'POST' && $action === 'changePassword') {

    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Please login first']);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    $result = $userController->changePassword(
        $_SESSION['user_id'],
        $data
    );

    if (isset($result['error'])) {
        http_response_code(400);
        echo json_encode(['error' => $result['error']]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Password changed successfully'
    ]);

    exit;
}


// POST: Logout
if ($method === 'POST' && $action === 'logout') {

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    echo json_encode([
        'success' => true,
        'message' => 'Logged out successfully.'
    ]);

    exit;
}

?>