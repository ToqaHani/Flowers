<?php
class Order {
    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function createOrder($userId,$subtotal,$shippingFee,$total,$paymentMethod,$address,$phone){
        $sql = "INSERT INTO orders (user_id, subtotal, shipping_fee, total, payment_method, shipping_address, phone) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
    return false;
}
        $stmt->bind_param("idddsss", $userId, $subtotal, $shippingFee, $total, $paymentMethod, $address, $phone);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        } else {
            return false;
        }
    }
    
    public function getOrdersByUserId($userId) {
        $sql = "SELECT * FROM orders WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);

if (!$stmt) {
    return false;
}

$stmt->bind_param("i", $userId);
        
        if($stmt->execute()) {
            $result = $stmt->get_result();
            return $result;
        } else {
            return false;
        }
    }

    public function getOrderById($orderId, $userId) {
        $sql = "SELECT * FROM orders WHERE order_id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($sql);

if (!$stmt) {
    return false;
}

$stmt->bind_param("ii", $orderId, $userId);
        
        if($stmt->execute()) {
            $result = $stmt->get_result();
            return $result;
        } else {
            return false;
        }
    }
    
    public function getOrderItems($orderId, $userId){
        $sql = "SELECT order_items.quantity, order_items.unit_price, flowers.name, flowers.image
        FROM order_items
        INNER JOIN flowers
        ON order_items.flower_id = flowers.flower_id
        INNER JOIN orders
        ON order_items.order_id = orders.order_id
        WHERE orders.order_id = ? AND orders.user_id = ?";
        
        $stmt = $this->conn->prepare($sql);

if (!$stmt) {
    return false;
}

$stmt->bind_param("ii", $orderId, $userId);
        
        if($stmt->execute()) {
            $result = $stmt->get_result();
            return $result;
        } else {
            return false;
        }
    }

    public function addOrderItems($orderId, $items) {
        $subtotal = 0;
        if (empty($items)) {
            return false;
        }
        $sql = "INSERT INTO order_items (order_id, flower_id, quantity, unit_price)
            VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
    return false;
}
        foreach ($items as $item) {
            if (
    !is_array($item) ||
    !isset($item['flower_id'], $item['quantity']) ||
    !filter_var($item['flower_id'], FILTER_VALIDATE_INT) ||
    !filter_var($item['quantity'], FILTER_VALIDATE_INT) ||
    $item['flower_id'] <= 0 ||
    $item['quantity'] <= 0
) {
    return false;
}
        $flowerId = $item['flower_id'];
        $quantity = $item['quantity'];
        $priceSql = "SELECT price, stock FROM flowers WHERE flower_id = ? FOR UPDATE";
        $priceStmt = $this->conn->prepare($priceSql);

if (!$priceStmt) {
    return false;
}

$priceStmt->bind_param("i", $flowerId);
        if (!$priceStmt->execute()) {
            return false;
        }
        $priceResult = $priceStmt->get_result();
        if ($priceResult->num_rows == 0) {
            return false;
        }
        $product = $priceResult->fetch_assoc();
        $unitPrice = $product['price'];
        $stock = $product['stock'];
        if ($quantity <= 0 || $quantity > $stock) {
            return false;
        }
        $subtotal += $unitPrice * $quantity;
        $updateSql = "UPDATE flowers SET stock = stock - ? WHERE flower_id = ? AND stock >= ?";
        $updateStmt = $this->conn->prepare($updateSql);

if (!$updateStmt) {
    return false;
}

$updateStmt->bind_param("iii", $quantity, $flowerId, $quantity);
        if (!$updateStmt->execute() || $updateStmt->affected_rows != 1) {
            return false;
        }
        $stmt->bind_param("iiid", $orderId, $flowerId, $quantity, $unitPrice);

        if (!$stmt->execute()) {
            return false;
        }
    }
    return [
    'success' => true,
    'subtotal' => $subtotal
    ];
    }
    public function updateOrderTotals($orderId, $subtotal, $shippingFee, $total){
        $sql = "UPDATE orders 
            SET subtotal = ?, shipping_fee = ?, total = ?
            WHERE order_id = ?";
            $stmt = $this->conn->prepare($sql);

if (!$stmt) {
    return false;
}

$stmt->bind_param("dddi", $subtotal, $shippingFee, $total, $orderId);
            return $stmt->execute();
    }
}
?>