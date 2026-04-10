<?php
header('Content-Type: application/json');
require_once '../includes/functions.php';
require_once '../config/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login first']);
        exit();
    }
    
    $orders = getUserOrders($_SESSION['user_id']);
    echo json_encode(['success' => true, 'orders' => $orders]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>