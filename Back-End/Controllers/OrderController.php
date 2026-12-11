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

    // Get all orders belonging to a specific user
    public function getMyOrders($userId)
    {
        if (!filter_var($userId, FILTER_VALIDATE_INT) || $userId <= 0) {
            return false;
        }

        return $this->order->getOrdersByUserId($userId);
    }

    // Get order details and its items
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
        $shippingFee,
        $paymentMethod,
        $address,
        $phone,
        $items
    ) {
        // Validate order data
        $allowedPayments = ['credit', 'cash', 'insta'];

        if (
            !filter_var($userId, FILTER_VALIDATE_INT) ||
            $userId <= 0 ||
            !is_numeric($shippingFee) ||
            $shippingFee < 0 ||
            !in_array($paymentMethod, $allowedPayments, true) ||
            !is_string($address) ||
            trim($address) === '' ||
            !is_string($phone) ||
            trim($phone) === '' ||
            !is_array($items) ||
            empty($items)
        ) {
            return false;
        }

        $transactionStarted = false;

        try {
            // Start transaction
            if (!$this->conn->begin_transaction()) {
                return false;
            }

            $transactionStarted = true;

            // Create order with temporary totals
            $orderId = $this->order->createOrder(
                $userId,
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

            // Add order items and decrease stock
            $itemsAdded = $this->orderItems->addOrderItems(
                $orderId,
                $items
            );

            if ($itemsAdded === false) {
                throw new Exception("Failed to add order items");
            }

            // Calculate totals
            $subtotal = $itemsAdded['subtotal'];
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

            // Save all changes
            if (!$this->conn->commit()) {
                throw new Exception("Failed to commit transaction");
            }

            return $orderId;

        } catch (Throwable $e) {

            // Undo all changes if something fails
            if ($transactionStarted) {
                $this->conn->rollback();
            }

            return false;
        }
    }
}

?>