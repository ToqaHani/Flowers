<?php

require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../Models/OrderItems.php';

class OrderController
{
    private $conn;
    private $order;
    private $orderItems;

    public function __construct($db)
    {
        $this->conn = $db;
        $this->order = new Order($db);
        $this->orderItems = new OrderItems($db);
    }

    // Get all orders for a specific user
    public function getMyOrders($userId)
    {
        if (
            !filter_var($userId, FILTER_VALIDATE_INT) ||
            $userId <= 0
        ) {
            return false;
        }

        return $this->order->getOrdersByUserId($userId);
    }

    // Get details of a specific order for a user
    public function getOrderDetails($orderId, $userId)
    {
        if (
            !filter_var($orderId, FILTER_VALIDATE_INT) ||
            !filter_var($userId, FILTER_VALIDATE_INT) ||
            $orderId <= 0 ||
            $userId <= 0
        ) {
            return false;
        }

        $orderDetails = $this->order->getOrderById($orderId, $userId);

        if (!$orderDetails || $orderDetails->num_rows === 0) {
            return false;
        }

        $orderItems = $this->orderItems->getOrderItems($orderId, $userId);

        if ($orderItems === false) {
            return false;
        }

        return [
            'orderDetails' => $orderDetails,
            'orderItems' => $orderItems
        ];
    }

    // Create a new order
    public function createOrder(
        $userId,
        $customerName,
        $customerEmail,
        $shippingFee,
        $paymentMethod,
        $address,
        $phone,
        $items
    ) {

        // Fixed shipping fee
        $shippingFee = 50;

        if (
            !filter_var($userId, FILTER_VALIDATE_INT) ||
            $userId <= 0 ||
            empty(trim($customerName)) ||
            !filter_var($customerEmail, FILTER_VALIDATE_EMAIL) ||
            !in_array($paymentMethod, ['credit', 'cash', 'insta'], true) ||
            empty(trim($address)) ||
            empty(trim($phone)) ||
            !is_array($items) ||
            empty($items)
        ) {
            return false;
        }

        try {
            $this->conn->begin_transaction();

            // Create order with temporary totals
            $orderId = $this->order->createOrder(
                $userId,
                trim($customerName),
                trim($customerEmail),
                0,
                $shippingFee,
                0,
                $paymentMethod,
                trim($address),
                trim($phone)
            );

            if (!$orderId) {
                throw new Exception("Failed to create order");
            }

            // Add order items and calculate subtotal
            $itemsResult = $this->orderItems->addOrderItems(
                $orderId,
                $items
            );

            if (
                !$itemsResult ||
                !isset($itemsResult['success']) ||
                $itemsResult['success'] !== true
            ) {
                throw new Exception("Failed to add order items");
            }

            $subtotal = $itemsResult['subtotal'];
            $total = $subtotal + $shippingFee;

            // Update order totals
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

    // Get all orders for Admin
    public function getAllOrders()
    {
        return $this->order->getAllOrders();
    }

    // Get specific order details for Admin
    public function getAdminOrderDetails($orderId)
    {
        if (
            !filter_var($orderId, FILTER_VALIDATE_INT) ||
            $orderId <= 0
        ) {
            return false;
        }

        $result = $this->order->getAdminOrderDetails($orderId);

        if (!$result || $result->num_rows === 0) {
            return false;
        }

        return $result;
    }

    // Update order status (Admin)
    public function updateOrderStatus($orderId, $status)
    {
        $allowedStatuses = [
            'Pending',
            'Processing',
            'Shipped',
            'Delivered',
            'Cancelled'
        ];

        if (
            !filter_var($orderId, FILTER_VALIDATE_INT) ||
            $orderId <= 0 ||
            !in_array($status, $allowedStatuses, true)
        ) {
            return false;
        }

        return $this->order->updateOrderStatus($orderId, $status);
    }
}

?>