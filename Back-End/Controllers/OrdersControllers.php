<?php
require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../Models/OrderItems.php';
class OrdersControllers {
    private $conn;
    private $order;
    private $orderItems;
    public function __construct($db) {
        $this->conn = $db;
        $this->order = new Order($db);
        $this->orderItems = new OrderItems($db);
    }

    public function getMyOrders($userId) {
        return $this->order->getOrdersByUserId($userId);
    }

    public function getOrderDetails($orderId, $userId) {
        $orderDetails = $this->order->getOrderById($orderId, $userId);
        if (!$orderDetails || $orderDetails->num_rows == 0) {
            return false;
        }
        $orderItems = $this->orderItems->getOrderItems($orderId, $userId);
        if (!$orderItems) {
            return false;
        }
        return ['orderDetails' => $orderDetails, 'orderItems' => $orderItems];
    }

    public function createOrder($userId, $shippingFee, $paymentMethod, $address, $phone, $items) {

    try {
        $this->conn->begin_transaction();

        $orderId = $this->order->createOrder(
            $userId,
            0,
            $shippingFee,
            0,
            $paymentMethod,
            $address,
            $phone
        );

        if (!$orderId) {
            throw new Exception("Failed to create order");
        }

        $itemsAdded = $this->orderItems->addOrderItems($orderId, $items);

        if ($itemsAdded === false) {
            throw new Exception("Failed to add order items");
        }

        $subtotal = $itemsAdded['subtotal'];
        $total = $subtotal + $shippingFee;

        $updated = $this->order->updateOrderTotals(
            $orderId,
            $subtotal,
            $shippingFee,
            $total
        );

        if (!$updated) {
            throw new Exception("Failed to update order totals");
        }

        $this->conn->commit();

        return $orderId;

    } catch (Throwable $e) {

        $this->conn->rollback();

        return false;
    }
}
}
?>