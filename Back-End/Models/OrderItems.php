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
        if (
            !filter_var($orderId, FILTER_VALIDATE_INT) ||
            $orderId <= 0 ||
            !is_array($items) ||
            empty($items)
        ) {
            return false;
        }


        // Combine duplicate products
        $groupedItems = [];

        foreach ($items as $item) {

            if (
                !is_array($item) ||
                !isset($item['flower_id'], $item['quantity'])
            ) {
                return false;
            }

            $flowerId = filter_var(
                $item['flower_id'],
                FILTER_VALIDATE_INT
            );

            $quantity = filter_var(
                $item['quantity'],
                FILTER_VALIDATE_INT
            );

            if (
                $flowerId === false ||
                $quantity === false ||
                $flowerId <= 0 ||
                $quantity <= 0
            ) {
                return false;
            }

            if (!isset($groupedItems[$flowerId])) {
                $groupedItems[$flowerId] = 0;
            }

            $groupedItems[$flowerId] += $quantity;

            if ($groupedItems[$flowerId] > PHP_INT_MAX) {
                return false;
            }
        }


        $subtotal = 0;


        // Prepare insert statement
        $insertSql = "INSERT INTO order_items
                        (order_id, flower_id, quantity, unit_price)
                      VALUES (?, ?, ?, ?)";

        $insertStmt = $this->conn->prepare($insertSql);

        if (!$insertStmt) {
            return false;
        }


        // Prepare stock update statement
        $updateSql = "UPDATE flowers
                      SET stock = stock - ?
                      WHERE flower_id = ?
                      AND stock >= ?";

        $updateStmt = $this->conn->prepare($updateSql);

        if (!$updateStmt) {
            $insertStmt->close();
            return false;
        }


        foreach ($groupedItems as $flowerId => $quantity) {

            // Get current price and stock
            $priceSql = "SELECT price, stock
                         FROM flowers
                         WHERE flower_id = ?
                         FOR UPDATE";

            $priceStmt = $this->conn->prepare($priceSql);

            if (!$priceStmt) {
                $insertStmt->close();
                $updateStmt->close();
                return false;
            }


            $priceStmt->bind_param("i", $flowerId);

            if (!$priceStmt->execute()) {
                $priceStmt->close();
                $insertStmt->close();
                $updateStmt->close();
                return false;
            }


            $priceResult = $priceStmt->get_result();

            if (!$priceResult || $priceResult->num_rows === 0) {
                $priceStmt->close();
                $insertStmt->close();
                $updateStmt->close();
                return false;
            }


            $flower = $priceResult->fetch_assoc();

            $priceStmt->close();


            $unitPrice = (float) $flower['price'];
            $stock = (int) $flower['stock'];


            // Validate price and stock
            if (
                !is_finite($unitPrice) ||
                $unitPrice < 0 ||
                $stock < 0 ||
                $quantity > $stock
            ) {
                $insertStmt->close();
                $updateStmt->close();
                return false;
            }


            // Calculate subtotal
            $subtotal += $unitPrice * $quantity;


            // Decrease stock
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
                $insertStmt->close();
                $updateStmt->close();
                return false;
            }


            // Insert order item
            $insertStmt->bind_param(
                "iiid",
                $orderId,
                $flowerId,
                $quantity,
                $unitPrice
            );

            if (!$insertStmt->execute()) {
                $insertStmt->close();
                $updateStmt->close();
                return false;
            }

        }


        $insertStmt->close();
        $updateStmt->close();


        return [
            'success' => true,
            'subtotal' => $subtotal
        ];
    }
}

?>