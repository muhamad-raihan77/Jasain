<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $service_date = $_POST['service_date'];
    $notes = $_POST['notes'];
    
    try {
        // Check if order exists and belongs to current user
        $checkStmt = $pdo->prepare("
            SELECT o.*, s.price, s.status as service_status 
            FROM orders o
            JOIN services s ON o.service_id = s.service_id
            WHERE o.order_id = ? AND o.customer_id = ? AND o.status = 'pending'
        ");
        $checkStmt->execute([$order_id, $_SESSION['user_id']]);
        $order = $checkStmt->fetch();
        
        if ($order && $order['service_status'] === 'available') {
            // Update the order
            $updateStmt = $pdo->prepare("
                UPDATE orders 
                SET service_date = ?, notes = ?
                WHERE order_id = ? AND customer_id = ? AND status = 'pending'
            ");
            $updateStmt->execute([$service_date, $notes, $order_id, $_SESSION['user_id']]);
            
            $_SESSION['success'] = "Order has been updated successfully.";
        } else {
            $_SESSION['error'] = "Cannot edit this order. The service might be unavailable or the order is no longer pending.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Failed to update order.";
    }
    
    header('Location: orders.php');
    exit();
}