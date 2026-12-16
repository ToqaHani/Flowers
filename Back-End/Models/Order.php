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
        $customerName,
        $customerEmail,
        $subtotal,
        $shippingFee,
        $total,
        $paymentMethod,
        $address,
        $phone
    ) {
        $sql = "INSERT INTO orders
                (
                    user_id,
                    customer_name,
                    customer_email,
                    subtotal,
                    shipping_fee,
                    total,
                    payment_method,
                    shipping_address,
                    phone
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "issdddsss",
            $userId,
            $customerName,
            $customerEmail,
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

    // Get dashboard statistics
    public function getDashboardStats(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_orders,
                    COALESCE(
                        SUM(
                            CASE
                                WHEN order_status != 'cancelled'
                                THEN total
                                ELSE 0
                            END
                        ), 0
                    ) AS total_revenue
                FROM orders";

        $result = $this->conn->query($sql);

        if (!$result) {
            return [
                'total_orders' => 0,
                'total_revenue' => 0
            ];
        }

        $stats = $result->fetch_assoc();
        $result->free();

        return [
            'total_orders' => (int) $stats['total_orders'],
            'total_revenue' => (float) $stats['total_revenue']
        ];
    }

    // Get sales overview for the last 6 months
    public function getSalesOverview(): array
    {
        $sql = "SELECT
                    DATE_FORMAT(order_date, '%Y-%m') AS month,
                    SUM(total) AS sales
                FROM orders
                WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                  AND order_status != 'cancelled'
                GROUP BY DATE_FORMAT(order_date, '%Y-%m')
                ORDER BY month ASC";

        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        $sales = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $sales;
    }

    // Get recent orders
    public function getRecentOrders(): array
    {
        $sql = "SELECT
                    order_id,
                    order_date,
                    total,
                    order_status,
                    customer_name AS full_name
                FROM orders
                ORDER BY order_date DESC
                LIMIT 5";

        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        $orders = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $orders;
    }

    // Get all orders for Admin
    public function getAllOrders()
    {
        $sql = "SELECT
                    orders.order_id,
                    orders.user_id,
                    orders.order_date,
                    orders.total,
                    orders.payment_method,
                    orders.payment_status,
                    orders.order_status,
                    orders.customer_name AS full_name,
                    GROUP_CONCAT(flowers.name SEPARATOR ', ') AS products
                FROM orders
                LEFT JOIN order_items
                    ON orders.order_id = order_items.order_id
                LEFT JOIN flowers
                    ON order_items.flower_id = flowers.flower_id
                GROUP BY orders.order_id
                ORDER BY orders.order_date DESC";

        $result = $this->conn->query($sql);

        if (!$result) {
            return false;
        }

        return $result;
    }

    // Get specific order details for Admin
    public function getAdminOrderDetails($orderId)
    {
        $sql = "SELECT
                    orders.*,
                    orders.customer_name AS full_name,
                    orders.customer_email AS email,
                    order_items.quantity,
                    order_items.unit_price,
                    flowers.name AS product_name,
                    flowers.image AS product_image
                FROM orders
                LEFT JOIN order_items
                    ON orders.order_id = order_items.order_id
                LEFT JOIN flowers
                    ON order_items.flower_id = flowers.flower_id
                WHERE orders.order_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $orderId);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();

        $stmt->close();

        return $result;
    }

    // Update order status (Admin)
    public function updateOrderStatus($orderId, $status)
    {
        $sql = "UPDATE orders
                SET order_status = ?
                WHERE order_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $status, $orderId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
}

?>