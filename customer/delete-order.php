<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    
    try {
        // Check if order exists and belongs to current user
        $checkStmt = $pdo->prepare("
            SELECT o.*, s.status as service_status 
            FROM orders o
            JOIN services s ON o.service_id = s.service_id
            WHERE o.order_id = ? AND o.customer_id = ? AND o.status = 'pending'
        ");
        $checkStmt->execute([$order_id, $_SESSION['user_id']]);
        
        if ($checkStmt->fetch()) {
            // Delete the order
            $deleteStmt = $pdo->prepare("
                DELETE FROM orders 
                WHERE order_id = ? AND customer_id = ? AND status = 'pending'
            ");
            $deleteStmt->execute([$order_id, $_SESSION['user_id']]);
            
            $_SESSION['success'] = "Order has been deleted successfully.";
        } else {
            $_SESSION['error'] = "Cannot delete this order. Only pending orders can be deleted.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Failed to delete order.";
    }
}

header('Location: orders.php');
exit();