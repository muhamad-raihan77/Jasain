<?php
/**
 * Jasain - Database & Application Configuration Template
 * Copy this file to includes/config.php and update your database credentials if needed.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_NAME', getenv('DB_NAME') ?: 'jasain');

// Base URL configuration (adjust to your local path or production domain)
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Jasain');
}

try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    die("Database connection error. Please verify your configuration and database status.");
}

// Helper functions
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

function is_admin() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'administrator']);
}

function is_provider() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'provider';
}

function is_customer() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
}

function base_url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

function require_login() {
    if (!is_logged_in()) {
        redirect(base_url('user/login.php'));
    }
}

function require_admin() {
    if (!is_logged_in() || !is_admin()) {
        redirect(base_url('user/login.php'));
    }
}

function require_provider() {
    if (!is_logged_in() || !is_provider()) {
        redirect(base_url('user/login.php'));
    }
}

function require_customer() {
    if (!is_logged_in() || !is_customer()) {
        redirect(base_url('user/login.php'));
    }
}

function redirect($location) {
    header("Location: $location");
    exit;
}

function get_user_dashboard() {
    if (!is_logged_in()) return base_url('user/login.php');
    
    switch($_SESSION['role']) {
        case 'admin':
        case 'administrator':
            return base_url('admin/dashboard.php');
        case 'provider':
            return base_url('provider/dashboard.php');
        case 'customer':
            return base_url('customer/dashboard.php');
        default:
            return base_url('index.php');
    }
}

function sanitize_input($data) {
    if (is_null($data)) return '';
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function logout() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $_SESSION = array();
    
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    session_destroy();
}
