<?php
session_start();

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header('Location: ../../user/login.php');
    exit();
}

require_once '../../includes/config.php';

// Fetch provider's transactions
$provider_id = $_SESSION['user_id'];
$sql = "SELECT 
            e.*,
            o.order_date,
            o.service_date,
            o.status as order_status,
            s.service_name,
            u.username as customer_name,
            u.email as customer_email
        FROM earnings e
        LEFT JOIN orders o ON e.order_id = o.order_id
        LEFT JOIN services s ON o.service_id = s.service_id
        LEFT JOIN users u ON o.customer_id = u.user_id
        WHERE e.provider_id = ?
        ORDER BY e.earning_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$provider_id]);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="transactions_report_' . date('Y-m-d') . '.csv"');
header('Pragma: no-cache');
header('Expires: 0');

// Create output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM for proper Excel encoding
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add CSV headers
fputcsv($output, [
    'Transaction ID',
    'Order ID',
    'Service',
    'Customer',
    'Customer Email',
    'Amount',
    'Status',
    'Order Date',
    'Service Date',
    'Transaction Date'
]);

// Add data rows
foreach ($transactions as $transaction) {
    fputcsv($output, [
        '#' . $transaction['earning_id'],
        '#' . $transaction['order_id'],
        $transaction['service_name'],
        $transaction['customer_name'],
        $transaction['customer_email'],
        'Rp ' . number_format($transaction['amount'], 0, ',', '.'),
        $transaction['status'],
        date('d M Y', strtotime($transaction['order_date'])),
        date('d M Y', strtotime($transaction['service_date'])),
        date('d M Y', strtotime($transaction['earning_date']))
    ]);
}

// Close the output stream
fclose($output);
exit();