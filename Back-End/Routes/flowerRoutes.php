<?php

require_once __DIR__ . '/../Controllers/FlowerController.php';

$flowerController = new FlowerController($conn);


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


// GET: Get flower statistics
if ($method === 'GET' && $action === 'flowerStats') {

    $flowerController->getFlowerStats();

    exit;
}


// GET: Get flower categories
if ($method === 'GET' && $action === 'categories') {

    $flowerController->getCategories();

    exit;
}


// POST: Create a new flower
if ($method === 'POST' && $action === 'createFlower') {

    $flowerController->createFlower();

    exit;
}


// POST / PUT / PATCH: Update flower
if (
    in_array($method, ['POST', 'PUT', 'PATCH'], true) &&
    $action === 'updateFlower'
) {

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


// DELETE: Delete flower
if ($method === 'DELETE' && $action === 'deleteFlower') {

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