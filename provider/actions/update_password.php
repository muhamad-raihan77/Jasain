<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';

try {
    // First verify current password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE user_id = ? AND role = 'provider'");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!password_verify($_POST['current_password'], $user['password'])) {
        die(json_encode(['success' => false, 'message' => 'Current password is incorrect']));
    }

    // Update to new password
    $new_password_hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ? AND role = 'provider'");
    $stmt->execute([$new_password_hash, $_SESSION['user_id']]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}