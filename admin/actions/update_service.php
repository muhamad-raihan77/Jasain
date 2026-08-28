<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';

try {
    $stmt = $pdo->prepare("UPDATE services 
                          SET category_id = ?, provider_id = ?, service_name = ?, 
                              description = ?, price = ?, status = ?
                          WHERE service_id = ?");
    
    $stmt->execute([
        $_POST['category_id'],
        $_POST['provider_id'],
        $_POST['service_name'],
        $_POST['description'],
        $_POST['price'],
        $_POST['status'],
        $_POST['service_id']
    ]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}