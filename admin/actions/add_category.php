<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';

try {
    $stmt = $pdo->prepare("INSERT INTO service_categories (category_name, description) VALUES (?, ?)");
    $stmt->execute([$_POST['category_name'], $_POST['description']]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}