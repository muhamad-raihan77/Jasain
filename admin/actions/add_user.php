<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized access']));
}

require_once '../../includes/config.php';

try {
    // Validate input
    $required_fields = ['username', 'password', 'email', 'full_name', 'role'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("$field is required");
        }
    }

    // Hash password
    $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Prepare SQL statement
    $sql = "INSERT INTO users (username, password, email, full_name, phone_number, address, role) 
            VALUES (:username, :password, :email, :full_name, :phone_number, :address, :role)";
    
    $stmt = $pdo->prepare($sql);
    
    // Execute with parameters
    $stmt->execute([
        'username' => $_POST['username'],
        'password' => $hashedPassword,
        'email' => $_POST['email'],
        'full_name' => $_POST['full_name'],
        'phone_number' => $_POST['phone_number'] ?? null,
        'address' => $_POST['address'] ?? null,
        'role' => $_POST['role']
    ]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode(['success' => false, 'message' => 'Username or email already exists']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}