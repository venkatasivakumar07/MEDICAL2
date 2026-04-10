<?php
require_once __DIR__ . '/../config/database.php';

// Generate unique order ID
function generateOrderId() {
    return 'ORD' . time() . rand(100, 999);
}

// Place new order
function placeOrder($user_id, $full_name, $phone, $address, $medicine_name, $quantity, $prescription_file = null) {
    global $conn;
    
    $order_id = generateOrderId();
    $estimated_delivery = date('Y-m-d H:i:s', strtotime('+30 minutes'));
    
    // Handle prescription upload
    $prescription_path = null;
    if ($prescription_file && $prescription_file['error'] === 0) {
        $upload_dir = UPLOAD_PATH . 'prescriptions/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($prescription_file['name'], PATHINFO_EXTENSION);
        $prescription_path = 'uploads/prescriptions/' . $order_id . '.' . $file_extension;
        $full_path = dirname(__DIR__) . '/assets/' . $prescription_path;
        
        move_uploaded_file($prescription_file['tmp_name'], $full_path);
    }
    
    // Insert order
    $query = "INSERT INTO orders (order_id, user_id, full_name, phone, address, medicine_name, quantity, prescription_path, estimated_delivery) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sissisiss", $order_id, $user_id, $full_name, $phone, $address, $medicine_name, $quantity, $prescription_path, $estimated_delivery);
    
    if (mysqli_stmt_execute($stmt)) {
        // Add to status history
        addOrderStatusHistory($order_id, 'pending', 'Order placed successfully');
        return ['success' => true, 'order_id' => $order_id];
    } else {
        return ['success' => false, 'message' => 'Failed to place order'];
    }
}

// Add order status history
function addOrderStatusHistory($order_id, $status, $notes) {
    global $conn;
    $query = "INSERT INTO order_status_history (order_id, status, notes) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sss", $order_id, $status, $notes);
    return mysqli_stmt_execute($stmt);
}

// Get order details
function getOrderDetails($order_id) {
    global $conn;
    $query = "SELECT * FROM orders WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $order_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Update order status
function updateOrderStatus($order_id, $status, $notes = '') {
    global $conn;
    
    $query = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $status, $order_id);
    
    if (mysqli_stmt_execute($stmt)) {
        addOrderStatusHistory($order_id, $status, $notes);
        return true;
    }
    return false;
}

// Get user orders
function getUserOrders($user_id) {
    global $conn;
    $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Save contact message
function saveContactMessage($name, $email, $message) {
    global $conn;
    $query = "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
    return mysqli_stmt_execute($stmt);
}

// Get order status with details
function getOrderStatusWithDetails($order_id) {
    global $conn;
    
    $query = "SELECT o.*, 
              (SELECT status FROM order_status_history WHERE order_id = o.order_id ORDER BY created_at DESC LIMIT 1) as current_status,
              (SELECT created_at FROM order_status_history WHERE order_id = o.order_id ORDER BY created_at DESC LIMIT 1) as last_update
              FROM orders o WHERE o.order_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $order_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}
?>