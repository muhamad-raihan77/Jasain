<?php
session_start();

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header('Location: ../user/login.php');
    exit();
}

require_once '../includes/config.php';

// Fetch provider's earnings with order details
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

// Calculate total earnings
$totalEarningsStmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0) as total
    FROM earnings 
    WHERE provider_id = ? AND status = 'paid'
");
$totalEarningsStmt->execute([$provider_id]);
$totalEarnings = $totalEarningsStmt->fetch()['total'];

// Calculate pending earnings
$pendingEarningsStmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0) as pending
    FROM earnings 
    WHERE provider_id = ? AND status = 'pending'
");
$pendingEarningsStmt->execute([$provider_id]);
$pendingEarnings = $pendingEarningsStmt->fetch()['pending'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - Provider Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200">
    <?php include 'components/header.php'; ?>
    
    <div class="flex">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="mb-8" data-aos="fade-down">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-800 mb-2">Transaction History</h1>
                            <p class="text-gray-600">Track your earnings and payment status</p>
                        </div>
                        <a href="actions/download_transactions.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
                            <i class="fas fa-download"></i>
                            Download Report
                        </a>
                    </div>
                </div>

                <!-- Earnings Overview -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8" data-aos="fade-up">
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-semibold text-gray-700">Total Earnings</h2>
                            <div class="p-3 bg-green-100 rounded-full">
                                <i class="fas fa-wallet text-green-500"></i>
                            </div>
                        </div>
                        <p class="text-3xl font-bold text-green-600">Rp <?php echo number_format($totalEarnings, 0, ',', '.'); ?></p>
                        <p class="text-gray-500 mt-2">Total paid earnings</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-semibold text-gray-700">Pending Earnings</h2>
                            <div class="p-3 bg-orange-100 rounded-full">
                                <i class="fas fa-clock text-orange-500"></i>
                            </div>
                        </div>
                        <p class="text-3xl font-bold text-orange-600">Rp <?php echo number_format($pendingEarnings, 0, ',', '.'); ?></p>
                        <p class="text-gray-500 mt-2">Earnings waiting for payment</p>
                    </div>
                </div>

                <!-- Transactions Table -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden" data-aos="fade-up">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php while ($transaction = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        #<?php echo $transaction['earning_id']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        #<?php echo $transaction['order_id']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($transaction['service_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($transaction['customer_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        Rp <?php echo number_format($transaction['amount'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?php if ($transaction['status'] === 'paid'): ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Paid
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                                Pending
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo date('d M Y', strtotime($transaction['earning_date'])); ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>