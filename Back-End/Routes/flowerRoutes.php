<?php

require_once __DIR__ . '/../Controllers/FlowerController.php';

$flowerController = new FlowerController($conn);


// Check if the current user is an admin
$isAdmin = isset($_SESSION['user_role']) &&
           $_SESSION['user_role'] === 'admin';


// GET: Get all flowers
if ($method === 'GET' && $action === 'allFlowers') {

    $flowerController->getFlowers();

    exit;
}


// GET: Get flower details
if ($method === 'GET' && $action === 'flowerDetails') {

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid flower ID.'
        ]);

        exit;
    }

    $flowerController->getFlowerById($id);

    exit;
}


// GET: Get flower categories
if ($method === 'GET' && $action === 'categories') {

    $flowerController->getCategories();

    exit;
}


// GET: Get flower statistics (Admin only)
if ($method === 'GET' && $action === 'flowerStats') {

    if (!$isAdmin) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Access denied. Admin only.'
        ]);

        exit;
    }

    $flowerController->getFlowerStats();

    exit;
}


// POST: Create a new flower (Admin only)
if ($method === 'POST' && $action === 'createFlower') {

    if (!$isAdmin) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Access denied. Admin only.'
        ]);

        exit;
    }

    $flowerController->createFlower();

    exit;
}


// POST / PUT / PATCH: Update flower (Admin only)
if (
    in_array($method, ['POST', 'PUT', 'PATCH'], true) &&
    $action === 'updateFlower'
) {

    if (!$isAdmin) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Access denied. Admin only.'
        ]);

        exit;
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid flower ID.'
        ]);

        exit;
    }

    $flowerController->updateFlower($id);

    exit;
}


// DELETE: Delete flower (Admin only)
if ($method === 'DELETE' && $action === 'deleteFlower') {

    if (!$isAdmin) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Access denied. Admin only.'
        ]);

        exit;
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid flower ID.'
        ]);

        exit;
    }

    $flowerController->deleteFlower($id);

    exit;
}

?>