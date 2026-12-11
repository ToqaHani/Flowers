<?php

class Order
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Create a new order
    public function createOrder(
        $userId,
        $subtotal,
        $shippingFee,
        $total,
        $paymentMethod,
        $address,
        $phone
    ) {
        $sql = "INSERT INTO orders
                (user_id, subtotal, shipping_fee, total,
                 payment_method, shipping_address, phone)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "idddsss",
            $userId,
            $subtotal,
            $shippingFee,
            $total,
            $paymentMethod,
            $address,
            $phone
        );

        $success = $stmt->execute();

        $orderId = $success ? $this->conn->insert_id : false;

        $stmt->close();

        return $orderId;
    }

    // Get all orders belonging to a specific user
    public function getOrdersByUserId($userId)
    {
        $sql = "SELECT *
                FROM orders
                WHERE user_id = ?
                ORDER BY order_date DESC";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $userId);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $stmt->close();

        return $result;
    }

    // Get a specific order belonging to a specific user
    public function getOrderById($orderId, $userId)
    {
        $sql = "SELECT *
                FROM orders
                WHERE order_id = ? AND user_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ii", $orderId, $userId);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $stmt->close();

        return $result;
    }

    // Update order totals
    public function updateOrderTotals(
        $orderId,
        $subtotal,
        $shippingFee,
        $total
    ) {
        $sql = "UPDATE orders
                SET subtotal = ?,
                    shipping_fee = ?,
                    total = ?
                WHERE order_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "dddi",
            $subtotal,
            $shippingFee,
            $total,
            $orderId
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
}

?>