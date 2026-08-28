<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header('Content-Type: application/json');
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';
header('Content-Type: application/json');

try {
    if (empty($_POST['subject']) || empty($_POST['message'])) {
        die(json_encode(['success' => false, 'message' => 'Subject and message are required']));
    }

    $attachment_path = null;

    // Handle file upload if present
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $allowed_mime_types = ['image/jpeg', 'image/png', 'application/pdf'];
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $max_size = 10 * 1024 * 1024; // 10MB

        if ($_FILES['attachment']['size'] > $max_size) {
            die(json_encode(['success' => false, 'message' => 'File size exceeds 10MB limit']));
        }

        // Validate MIME type safely using finfo
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['attachment']['tmp_name']);

        if (!in_array($mime, $allowed_mime_types)) {
            die(json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, and PDF files are allowed']));
        }

        $extension = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowed_extensions)) {
            die(json_encode(['success' => false, 'message' => 'Invalid file extension']));
        }

        $upload_dir = __DIR__ . '/../../uploads/support_tickets/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Generate safe randomized filename
        $safe_filename = 'ticket_' . bin2hex(random_bytes(16)) . '.' . $extension;
        $target_file = $upload_dir . $safe_filename;

        if (!move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
            die(json_encode(['success' => false, 'message' => 'Failed to save uploaded file']));
        }

        $attachment_path = 'uploads/support_tickets/' . $safe_filename;
    }

    // Insert support ticket into database
    $stmt = $pdo->prepare("INSERT INTO support_tickets (user_id, subject, priority, message, attachment, status, created_at) 
                          VALUES (?, ?, ?, ?, ?, 'open', NOW())");
    
    $stmt->execute([
        $_SESSION['user_id'],
        sanitize_input($_POST['subject']),
        sanitize_input($_POST['priority'] ?? 'medium'),
        sanitize_input($_POST['message']),
        $attachment_path
    ]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    error_log("Support Ticket DB Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error while saving ticket']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}