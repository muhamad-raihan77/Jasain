<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';

try {
    if (!isset($_POST['payroll_id']) || !isset($_POST['status'])) {
        throw new Exception('Missing required parameters');
    }

    $allowed_statuses = ['paid', 'cancelled'];
    if (!in_array($_POST['status'], $allowed_statuses)) {
        throw new Exception('Invalid status');
    }

    $stmt = $pdo->prepare("UPDATE payroll SET status = ? WHERE payroll_id = ?");
    $stmt->execute([$_POST['status'], $_POST['payroll_id']]);

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}