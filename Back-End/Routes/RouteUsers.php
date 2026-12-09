<?php
require_once __DIR__ . '/../Controllers/UserController.php';

$userController = new UserController($conn);

if ($method === 'GET' && $action === 'getUsers') {
    $users = $userController->getUsers();
    if ($users) {
        $usersArray = [];
        while ($row = $users->fetch_assoc()) {
            $usersArray[] = $row;
        }
        echo json_encode($usersArray);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'Failed to fetch users']);
    }
}

if ($method === 'POST' && $action === 'createUser') {
    $rawInput = file_get_contents("php://input");
    $data = json_decode($rawInput, true);
    if (!is_array($data) || empty($data)) {
        $data = $_POST;
    }

    if (empty($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    $userId = $userController->createUser($data);
    if ($userId === false) {
        http_response_code(400);
        echo json_encode(['error' => 'Failed to create user']);
        exit;
    }

    http_response_code(201);
    echo json_encode([
        'message' => 'User created successfully',
        'user_id' => $userId
    ]);
}

if ($method === 'POST' && $action === 'deleteUser') {
    $rawInput = file_get_contents("php://input");
    $data = json_decode($rawInput, true);
    $userId = $data['user_id'] ?? ($_POST['user_id'] ?? ($_GET['user_id'] ?? null));

    $deleted = $userController->deleteUser($userId);
    if (!$deleted) {
        http_response_code(400);
        echo json_encode(['error' => 'Failed to delete user']);
        exit;
    }

    echo json_encode(['message' => 'User deleted successfully']);
    exit;
}

if ($method === 'POST' && $action === 'register') {
    $rawInput = file_get_contents("php://input");
    $data = json_decode($rawInput, true);
    if (!is_array($data) || empty($data)) {
        $data = $_POST;
    }

    $result = $userController->registerUser($data);
    if (isset($result['error'])) {
        http_response_code(400);
        echo json_encode(['error' => $result['error']]);
        exit;
    }

    $_SESSION['user_id']   = $result['user_id'];
    $_SESSION['user_role'] = $result['role'];

    http_response_code(201);
    echo json_encode([
        'message' => 'Registered successfully',
        'user_id' => $result['user_id'],
        'role'    => $result['role']
    ]);
    exit;
}

if ($method === 'POST' && $action === 'login') {
    $rawInput = file_get_contents("php://input");
    $data = json_decode($rawInput, true);
    if (!is_array($data) || empty($data)) {
        $data = $_POST;
    }

    $email    = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    $loggedInUser = $userController->loginUser($email, $password);
    if (!$loggedInUser) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid email or password']);
        exit;
    }

    $_SESSION['user_id']   = $loggedInUser['user_id'];
    $_SESSION['full_name'] = $loggedInUser['full_name'];
    $_SESSION['user_role'] = $loggedInUser['role'];

    echo json_encode([
        'message' => 'Login successful',
        'user'    => $loggedInUser
    ]);
    exit;
}
?>
