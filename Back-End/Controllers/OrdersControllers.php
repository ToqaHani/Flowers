<?php
require_once __DIR__ . '/../Models/Order.php';
class OrderController {
    private $conn;
    private $order;
    public function __construct($db) {
        $this->conn = $db;
        $this->order = new Order($db);
    }

    public function getMyOrders($userId) {
        return $this->order->getOrdersByUserId($userId);
    }

    public function getOrderDetails($orderId, $userId) {
        $orderDetails = $this->order->getOrderById($orderId, $userId);
        if (!$orderDetails || $orderDetails->num_rows == 0) {
            return false;
        }
        $orderItems = $this->order->getOrderItems($orderId, $userId);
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

        $itemsAdded = $this->order->addOrderItems($orderId, $items);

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