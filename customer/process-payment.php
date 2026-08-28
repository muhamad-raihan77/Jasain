<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header('Location: orders.php');
    exit();
}

$order_id = $_GET['order_id'];

// Update earnings status to paid
$stmt = $pdo->prepare("UPDATE earnings SET status = 'paid' WHERE order_id = ?");
$stmt->execute([$order_id]);

header('Location: orders.php');
exit();