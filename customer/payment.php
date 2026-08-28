<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer' || !isset($_GET['order_id'])) {
    header('Location: orders.php');
    exit();
}

$order_id = $_GET['order_id'];

// Fetch order details
$stmt = $pdo->prepare("
    SELECT 
        o.*,
        s.service_name,
        s.provider_id,
        u.full_name as provider_name,
        e.status as payment_status
    FROM orders o
    LEFT JOIN services s ON o.service_id = s.service_id
    LEFT JOIN users u ON s.provider_id = u.user_id
    LEFT JOIN earnings e ON o.order_id = e.order_id
    WHERE o.order_id = ? AND o.customer_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order || $order['status'] !== 'completed') {
    header('Location: orders.php');
    exit();
}

// Process payment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Update earnings status to paid
        $stmt = $pdo->prepare("
            INSERT INTO earnings (order_id, provider_id, amount, status)
            VALUES (?, ?, ?, 'paid')
            ON DUPLICATE KEY UPDATE status = 'paid'
        ");
        $stmt->execute([$order_id, $order['provider_id'], $order['total_amount']]);

        $pdo->commit();
        
        header('Location: orders.php?payment=success');
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Payment processing failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Jasain</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'components/header.php'; ?>

    <main class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h1 class="text-2xl font-semibold text-gray-800 mb-6">Payment Details</h1>

                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <div class="space-y-4 mb-6">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">Order ID</span>
                        <span class="font-medium">#<?php echo str_pad($order['order_id'], 8, '0', STR_PAD_LEFT); ?></span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">Service</span>
                        <span class="font-medium"><?php echo htmlspecialchars($order['service_name']); ?></span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">Provider</span>
                        <span class="font-medium"><?php echo htmlspecialchars($order['provider_name']); ?></span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">Amount</span>
                        <span class="font-medium">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span>
                    </div>
                </div>

                <form method="POST" class="space-y-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h2 class="font-medium text-gray-800 mb-4">Payment Method</h2>
                        <div class="space-y-3">
                            <label class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="transfer" checked class="text-blue-600">
                                <span>Bank Transfer</span>
                            </label>
                            <div class="p-4 bg-white rounded-lg border mt-2">
                                <p class="font-medium">Bank Account Details:</p>
                                <p class="text-gray-600">Bank: BCA</p>
                                <p class="text-gray-600">Account Number: 1234567890</p>
                                <p class="text-gray-600">Account Name: Jasain Platform</p>
                            </div>

                            <label class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="dana" class="text-blue-600">
                                <span>DANA</span>
                            </label>
                            <div class="p-4 bg-white rounded-lg border mt-2">
                                <p class="text-gray-600">DANA Number: 081234567890</p>
                            </div>

                            <label class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="gopay" class="text-blue-600">
                                <span>GoPay</span>
                            </label>
                            <div class="p-4 bg-white rounded-lg border mt-2">
                                <p class="text-gray-600">GoPay Number: 081234567890</p>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Confirm Payment
                    </button>
                </form>

                <?php if ($order['payment_status'] === 'paid'): ?>
                    <div class="mt-6">
                        <button onclick="printReceipt(<?php echo $order['order_id']; ?>)" 
                                class="w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Print Receipt
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        function printReceipt(orderId) {
            // Open receipt in new window
            const receiptWindow = window.open(`receipt.php?order_id=${orderId}`, '_blank', 'width=800,height=600');
            
            // Print automatically when loaded
            receiptWindow.onload = function() {
                receiptWindow.print();
            };
        }
    </script>
</body>
</html>