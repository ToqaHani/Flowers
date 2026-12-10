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