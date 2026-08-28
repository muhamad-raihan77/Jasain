<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    try {
        // Check if the order exists and belongs to the current user
        $checkStmt = $pdo->prepare("
            SELECT o.* FROM orders o 
            WHERE o.order_id = ? 
            AND o.customer_id = ? 
            AND o.status = 'completed'
        ");
        $checkStmt->execute([$order_id, $_SESSION['user_id']]);
        $order = $checkStmt->fetch();

        if (!$order) {
            throw new Exception("Invalid order or unauthorized access");
        }

        // Check if review already exists
        $checkReviewStmt = $pdo->prepare("SELECT review_id FROM reviews WHERE order_id = ?");
        $checkReviewStmt->execute([$order_id]);
        if ($checkReviewStmt->fetch()) {
            throw new Exception("Review already exists for this order");
        }

        // Validate rating
        if (!is_numeric($rating) || $rating < 1 || $rating > 5) {
            throw new Exception("Please provide a valid rating between 1 and 5");
        }

        // Insert the review
        $stmt = $pdo->prepare("
            INSERT INTO reviews (order_id, rating, comment)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$order_id, $rating, $comment]);

        $_SESSION['success'] = "Thank you for your review!";
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }

    header('Location: orders.php');
    exit();
}

// If not POST request, redirect back to orders
header('Location: orders.php');
exit();