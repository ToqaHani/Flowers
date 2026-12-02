<?php
require_once __DIR__ . '/../Controllers/OrderControllers.php';
$orderController = new OrderController($conn);
if ($method === 'GET' && $action === 'myOrders') {
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    $orders = $orderController->getMyOrders($userId);
    if ($orders) {
    $ordersArray = [];

    while ($row = $orders->fetch_assoc()) {
        $ordersArray[] = $row;
    }

    echo json_encode($ordersArray);
    } 
    else {
    http_response_code(500);
    echo json_encode(['message' => 'Failed to fetch orders']);
    }
}

if ($method === 'GET' && $action === 'orderDetails') {
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    $orderId = $_GET['order_id'] ?? null;
    if (!$orderId || !filter_var($orderId, FILTER_VALIDATE_INT) || $orderId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid order ID']);
    exit;
    }
    $orderDetails = $orderController->getOrderDetails($orderId, $userId);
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
}
if ($method === 'POST' && $action === 'createOrder') {
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    $data = json_decode(file_get_contents("php://input"), true);
    if (!$data) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    $paymentMethod = $data['paymentMethod'] ?? '';
    $address = $data['address'] ?? '';
    $phone = $data['phone'] ?? '';
    $items = $data['items'] ?? [];
    $allowedPayments = ['credit', 'cash', 'insta'];

    if (
        !in_array($paymentMethod, $allowedPayments, true) ||
        empty(trim($address)) ||
        empty(trim($phone)) ||
        !is_array($items) ||
        empty($items)
    ) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing or invalid order data']);
        exit;
    }
    $shippingFee = 0;
    foreach ($items as $item) {
    if (!is_array($item) ||
        !isset($item['flower_id'], $item['quantity']) ||
        !filter_var($item['flower_id'], FILTER_VALIDATE_INT) ||
        !filter_var($item['quantity'], FILTER_VALIDATE_INT) ||
        $item['flower_id'] <= 0 ||
        $item['quantity'] <= 0
    ) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid order items']);
        exit;
    }
    }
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
}
?>