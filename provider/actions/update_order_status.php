<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';

try {
    // First verify that the order belongs to this provider
    $checkStmt = $pdo->prepare("
        SELECT o.order_id 
        FROM orders o
        JOIN services s ON o.service_id = s.service_id
        WHERE o.order_id = ? AND s.provider_id = ?
    ");
    $checkStmt->execute([$_POST['order_id'], $_SESSION['user_id']]);
    
    if ($checkStmt->rowCount() === 0) {
        die(json_encode(['success' => false, 'message' => 'Unauthorized access to this order']));
    }

    // Update the order status
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->execute([$_POST['status'], $_POST['order_id']]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}