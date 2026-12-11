<?php

require_once __DIR__ . '/../Controllers/OrderController.php';

$orderController = new OrderController($conn);


// GET: Get all orders for the logged-in user
if ($method === 'GET' && $action === 'myOrders') {

    $userId = $_SESSION['user_id'] ?? null;

    if (!$userId) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $orders = $orderController->getMyOrders($userId);

    if ($orders === false) {
        http_response_code(500);
        echo json_encode(['message' => 'Failed to fetch orders']);
        exit;
    }

    $ordersArray = [];

    while ($row = $orders->fetch_assoc()) {
        $ordersArray[] = $row;
    }

    echo json_encode($ordersArray);
    exit;
}


// GET: Get order details
if ($method === 'GET' && $action === 'orderDetails') {

    $userId = $_SESSION['user_id'] ?? null;

    if (!$userId) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);

    if (!$orderId || $orderId <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid order ID']);
        exit;
    }

    $orderDetails = $orderController->getOrderDetails(
        $orderId,
        $userId
    );

    if (!$orderDetails) {
        http_response_code(404);
        echo json_encode(['error' => 'Order not found']);
        exit;
    }

    $order = $orderDetails['orderDetails']->fetch_assoc();

    $items = [];

    while ($item = $orderDetails['orderItems']->fetch_assoc()) {
        $items[] = $item;
    }

    echo json_encode([
        'order' => $order,
        'items' => $items
    ]);

    exit;
}


// POST: Create a new order
if ($method === 'POST' && $action === 'createOrder') {

    $userId = $_SESSION['user_id'] ?? null;

    if (!$userId) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    $paymentMethod = $data['paymentMethod'] ?? '';
    $address = trim((string) ($data['address'] ?? ''));
    $phone = trim((string) ($data['phone'] ?? ''));
    $items = $data['items'] ?? [];

    $allowedPayments = ['credit', 'cash', 'insta'];

    if (
        !is_string($paymentMethod) ||
        !in_array($paymentMethod, $allowedPayments, true) ||
        $address === '' ||
        $phone === '' ||
        !is_array($items) ||
        empty($items)
    ) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing or invalid order data']);
        exit;
    }

    foreach ($items as $item) {

        if (
            !is_array($item) ||
            !isset($item['flower_id'], $item['quantity']) ||
            filter_var($item['flower_id'], FILTER_VALIDATE_INT) === false ||
            filter_var($item['quantity'], FILTER_VALIDATE_INT) === false ||
            (int) $item['flower_id'] <= 0 ||
            (int) $item['quantity'] <= 0
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid order items']);
            exit;
        }
    }

    $shippingFee = 0;

    $orderId = $orderController->createOrder(
        $userId,
        $shippingFee,
        $paymentMethod,
        $address,
        $phone,
        $items
    );

    if ($orderId === false) {
        http_response_code(400);
        echo json_encode(['error' => 'Failed to create order']);
        exit;
    }

    http_response_code(201);

    echo json_encode([
        'message' => 'Order created successfully',
        'order_id' => $orderId
    ]);

    exit;
}

?>