<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

require_once '../includes/config.php';

// Get date range from query parameters or default to current month
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

// Calculate total earnings
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0) as total_earnings
    FROM earnings
    WHERE status = 'paid'
    AND earning_date BETWEEN ? AND ?
");
$stmt->execute([$start_date, $end_date]);
$totalEarnings = $stmt->fetch()['total_earnings'];

// Calculate total payroll
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0) as total_payroll
    FROM payroll
    WHERE status = 'paid'
    AND payment_date BETWEEN ? AND ?
");
$stmt->execute([$start_date, $end_date]);
$totalPayroll = $stmt->fetch()['total_payroll'];

// Get earnings by provider
$stmt = $pdo->prepare("
    SELECT 
        u.full_name,
        COUNT(e.earning_id) as total_transactions,
        COALESCE(SUM(e.amount), 0) as total_amount
    FROM users u
    LEFT JOIN earnings e ON u.user_id = e.provider_id
    AND e.earning_date BETWEEN ? AND ?
    WHERE u.role = 'provider'
    GROUP BY u.user_id
    ORDER BY total_amount DESC
");
$stmt->execute([$start_date, $end_date]);
$providerEarnings = $stmt->fetchAll();

// Get monthly earnings trend with detailed information
$stmt = $pdo->prepare("
    SELECT 
        DATE_FORMAT(e.earning_date, '%Y-%m') as month,
        COALESCE(SUM(e.amount), 0) as monthly_total,
        COUNT(DISTINCT o.order_id) as total_orders,
        COUNT(DISTINCT e.provider_id) as total_providers
    FROM earnings e
    LEFT JOIN orders o ON e.order_id = o.order_id
    WHERE e.status = 'paid'
    AND e.earning_date >= DATE_SUB(CURRENT_DATE, INTERVAL 6 MONTH)
    GROUP BY month
    ORDER BY month ASC
");
$stmt->execute();
$monthlyTrend = $stmt->fetchAll();

// Calculate total revenue from completed orders
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(o.total_amount), 0) as total_revenue
    FROM orders o
    WHERE o.status = 'completed'
    AND o.order_date BETWEEN ? AND ?
");
$stmt->execute([$start_date, $end_date]);
$totalRevenue = $stmt->fetch()['total_revenue'];

// Calculate total expenses (payroll + other expenses)
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0) as total_expenses
    FROM payroll
    WHERE status = 'paid'
    AND payment_date BETWEEN ? AND ?
");
$stmt->execute([$start_date, $end_date]);
$totalExpenses = $stmt->fetch()['total_expenses'];

// Calculate net income
$netIncome = $totalRevenue - $totalExpenses;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Report - Jasain Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64 p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Financial Report</h1>
            <form class="flex gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date" name="start_date" value="<?php echo $start_date; ?>" 
                           class="mt-1 block rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">End Date</label>
                    <input type="date" name="end_date" value="<?php echo $end_date; ?>" 
                           class="mt-1 block rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <button type="submit" class="mt-6 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Filter
                </button>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Earnings</p>
                        <p class="text-2xl font-bold text-green-600">Rp <?php echo number_format($totalEarnings, 0, ',', '.'); ?></p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Payroll</p>
                        <p class="text-2xl font-bold text-blue-600">Rp <?php echo number_format($totalPayroll, 0, ',', '.'); ?></p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-file-invoice-dollar text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Net Income</p>
                        <p class="text-2xl font-bold <?php echo $netIncome >= 0 ? 'text-purple-600' : 'text-red-600'; ?>">
                            Rp <?php echo number_format($netIncome, 0, ',', '.'); ?>
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Revenue: Rp <?php echo number_format($totalRevenue, 0, ',', '.'); ?>
                        </p>
                    </div>
                    <div class="p-3 <?php echo $netIncome >= 0 ? 'bg-purple-100' : 'bg-red-100'; ?> rounded-full">
                        <i class="fas fa-chart-line <?php echo $netIncome >= 0 ? 'text-purple-600' : 'text-red-600'; ?> text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Trend Chart -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">Monthly Earnings Trend</h2>
                <div class="flex gap-4">
                    <div class="text-sm">
                        <span class="inline-block w-3 h-3 bg-blue-500 rounded-full mr-1"></span>
                        Earnings
                    </div>
                    <div class="text-sm">
                        <span class="inline-block w-3 h-3 bg-green-500 rounded-full mr-1"></span>
                        Orders
                    </div>
                </div>
            </div>
            <canvas id="earningsTrendChart" height="100"></canvas>
        </div>

        <!-- Provider Earnings Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800">Provider Earnings</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Provider Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Transactions</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Earnings</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($providerEarnings as $provider): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($provider['full_name']); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900"><?php echo number_format($provider['total_transactions']); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Rp <?php echo number_format($provider['total_amount'], 0, ',', '.'); ?></div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Initialize monthly trend chart with enhanced features
        const ctx = document.getElementById('earningsTrendChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthlyTrend, 'month')); ?>,
                datasets: [
                    {
                        label: 'Monthly Earnings',
                        data: <?php echo json_encode(array_column($monthlyTrend, 'monthly_total')); ?>,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Number of Orders',
                        data: <?php echo json_encode(array_column($monthlyTrend, 'total_orders')); ?>,
                        borderColor: 'rgb(34, 197, 94)',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (context.datasetIndex === 0) {
                                    return 'Earnings: Rp ' + context.raw.toLocaleString('id-ID');
                                } else {
                                    return 'Orders: ' + context.raw;
                                }
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Earnings (Rp)'
                        },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Number of Orders'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>