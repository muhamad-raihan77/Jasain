<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';

try {
    $stmt = $pdo->prepare("
        SELECT o.*, 
            u.username as customer_name,
            u.email as customer_email,
            s.service_name,
            p.username as provider_name
        FROM orders o
        LEFT JOIN users u ON o.customer_id = u.user_id
        LEFT JOIN services s ON o.service_id = s.service_id
        LEFT JOIN users p ON s.provider_id = p.user_id
        WHERE o.order_id = ?
    ");
    
    $stmt->execute([$_GET['id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        echo json_encode(['success' => true, 'order' => $order]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}