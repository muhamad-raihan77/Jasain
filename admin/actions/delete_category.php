<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';

try {
    // First check if category has any services
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM services WHERE category_id = ?");
    $stmt->execute([$_POST['category_id']]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        die(json_encode(['success' => false, 'message' => 'Cannot delete category: It has associated services']));
    }

    $stmt = $pdo->prepare("DELETE FROM service_categories WHERE category_id = ?");
    $stmt->execute([$_POST['category_id']]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}