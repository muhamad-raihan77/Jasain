<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';

try {
    // Validate input
    $required_fields = ['user_id', 'amount', 'payment_date', 'period_start', 'period_end'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("$field is required");
        }
    }

    // Validate dates
    $payment_date = new DateTime($_POST['payment_date']);
    $period_start = new DateTime($_POST['period_start']);
    $period_end = new DateTime($_POST['period_end']);

    if ($period_end < $period_start) {
        throw new Exception("Period end date cannot be before start date");
    }

    // Insert payroll record
    $stmt = $pdo->prepare("
        INSERT INTO payroll (
            user_id, 
            amount, 
            payment_date, 
            payment_period_start, 
            payment_period_end, 
            description,
            status
        ) VALUES (?, ?, ?, ?, ?, ?, 'pending')
    ");

    $stmt->execute([
        $_POST['user_id'],
        $_POST['amount'],
        $_POST['payment_date'],
        $_POST['period_start'],
        $_POST['period_end'],
        $_POST['description'] ?? null
    ]);

    header('Location: ../payroll.php?success=1');
    exit();

} catch (Exception $e) {
    header('Location: ../payroll.php?error=' . urlencode($e->getMessage()));
    exit();
}