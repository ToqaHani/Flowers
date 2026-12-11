<?php

class OrderItems
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get all items of a specific order belonging to a specific user
    public function getOrderItems($orderId, $userId)
    {
        $sql = "SELECT
                    order_items.quantity,
                    order_items.unit_price,
                    flowers.name,
                    flowers.image
                FROM order_items
                INNER JOIN flowers
                    ON order_items.flower_id = flowers.flower_id
                INNER JOIN orders
                    ON order_items.order_id = orders.order_id
                WHERE orders.order_id = ?
                AND orders.user_id = ?";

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

    // Add items to an order and update flowers stock
    public function addOrderItems($orderId, $items)
    {
        $subtotal = 0;

        if (empty($items) || !is_array($items)) {
            return false;
        }

        $sql = "INSERT INTO order_items
                    (order_id, flower_id, quantity, unit_price)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        foreach ($items as $item) {

            // Validate item data
            if (
                !is_array($item) ||
                !isset($item['flower_id'], $item['quantity']) ||
                !filter_var($item['flower_id'], FILTER_VALIDATE_INT) ||
                !filter_var($item['quantity'], FILTER_VALIDATE_INT) ||
                $item['flower_id'] <= 0 ||
                $item['quantity'] <= 0
            ) {
                $stmt->close();
                return false;
            }

            $flowerId = $item['flower_id'];
            $quantity = $item['quantity'];

            // Get flower price and stock
            $priceSql = "SELECT price, stock
                         FROM flowers
                         WHERE flower_id = ?
                         FOR UPDATE";

            $priceStmt = $this->conn->prepare($priceSql);

            if (!$priceStmt) {
                $stmt->close();
                return false;
            }

            $priceStmt->bind_param("i", $flowerId);

            if (!$priceStmt->execute()) {
                $priceStmt->close();
                $stmt->close();
                return false;
            }

            $priceResult = $priceStmt->get_result();

            if ($priceResult->num_rows === 0) {
                $priceStmt->close();
                $stmt->close();
                return false;
            }

            $flower = $priceResult->fetch_assoc();

            $unitPrice = $flower['price'];
            $stock = $flower['stock'];

            $priceStmt->close();

            // Check available stock
            if ($quantity > $stock) {
                $stmt->close();
                return false;
            }

            // Calculate subtotal
            $subtotal += $unitPrice * $quantity;

            // Decrease flower stock
            $updateSql = "UPDATE flowers
                          SET stock = stock - ?
                          WHERE flower_id = ?
                          AND stock >= ?";

            $updateStmt = $this->conn->prepare($updateSql);

            if (!$updateStmt) {
                $stmt->close();
                return false;
            }

            $updateStmt->bind_param(
                "iii",
                $quantity,
                $flowerId,
                $quantity
            );

            if (
                !$updateStmt->execute() ||
                $updateStmt->affected_rows !== 1
            ) {
                $updateStmt->close();
                $stmt->close();
                return false;
            }

            $updateStmt->close();

            // Insert order item
            $stmt->bind_param(
                "iiid",
                $orderId,
                $flowerId,
                $quantity,
                $unitPrice
            );

            if (!$stmt->execute()) {
                $stmt->close();
                return false;
            }
        }

        $stmt->close();

        return [
            'success' => true,
            'subtotal' => $subtotal
        ];
    }
}

?>