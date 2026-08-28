<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

// Check if order ID is provided
if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit();
}

$order_id = $_GET['id'];
$customer_id = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    // Check if the order belongs to the customer and is in pending status
    $stmt = $pdo->prepare("
        SELECT status 
        FROM orders 
        WHERE order_id = ? AND customer_id = ?
    ");
    $stmt->execute([$order_id, $customer_id]);
    $order = $stmt->fetch();

    if (!$order || $order['status'] !== 'pending') {
        throw new Exception('Invalid order or cannot be cancelled');
    }

    // Update order status to cancelled
    $stmt = $pdo->prepare("
        UPDATE orders 
        SET status = 'cancelled' 
        WHERE order_id = ? AND customer_id = ?
    ");
    $stmt->execute([$order_id, $customer_id]);

    // Delete any pending earnings record
    $stmt = $pdo->prepare("
        DELETE FROM earnings 
        WHERE order_id = ? AND status = 'pending'
    ");
    $stmt->execute([$order_id]);

    $pdo->commit();
    header('Location: orders.php?cancel=success');
    exit();

} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: orders.php?cancel=failed');
    exit();
}
?>