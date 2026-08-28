<?php
session_start();

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

require_once '../includes/config.php';

// Fetch customer data
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ? AND role = 'customer'");
$stmt->execute([$_SESSION['user_id']]);
$customer = $stmt->fetch();

// Fetch customer's orders
$stmt = $pdo->prepare("SELECT COUNT(*) as total_orders FROM orders WHERE customer_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$totalOrders = $stmt->fetch()['total_orders'];

// Fetch pending orders
$stmt = $pdo->prepare("SELECT COUNT(*) as pending_orders FROM orders WHERE customer_id = ? AND status = 'pending'");
$stmt->execute([$_SESSION['user_id']]);
$pendingOrders = $stmt->fetch()['pending_orders'];

// Add this query after the existing queries
$stmt = $pdo->prepare("
    SELECT o.order_id, o.order_date, o.service_date, o.status, o.total_amount, o.notes,
           s.service_name, u.full_name as provider_name
    FROM orders o
    JOIN services s ON o.service_id = s.service_id
    JOIN users u ON s.provider_id = u.user_id
    WHERE o.customer_id = ?
    ORDER BY o.order_date DESC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Customer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64 min-h-screen">
        <?php include 'components/header.php'; ?>
        
        <main class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <!-- Welcome Card -->
                <div class="col-span-2 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-8 text-white shadow-xl transform hover:scale-[1.02] transition-all duration-300" data-aos="fade-right">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-user-circle text-3xl"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold mb-2">Welcome back, <?php echo htmlspecialchars($customer['full_name']); ?>!</h2>
                            <p class="text-blue-100 text-lg">Manage your orders and explore services from our trusted providers.</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100" data-aos="fade-left">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-chart-pie mr-3 text-blue-500"></i>
                        Quick Stats
                    </h3>
                    <div class="space-y-6">
                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-xl">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Total Orders</span>
                                <span class="text-3xl font-bold text-blue-600"><?php echo $totalOrders; ?></span>
                            </div>
                        </div>
                        <div class="bg-gradient-to-r from-orange-50 to-orange-100 p-4 rounded-xl">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Pending Orders</span>
                                <span class="text-3xl font-bold text-orange-500"><?php echo $pendingOrders; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden" data-aos="fade-up">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-shopping-bag text-blue-500"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800">Recent Orders</h2>
                    </div>
                    <a href="orders.php" class="text-blue-600 hover:text-blue-700 font-medium flex items-center space-x-1 group">
                        <span>View All</span>
                        <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order ID</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Service</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Dates</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if ($stmt->rowCount() > 0): ?>
                                <?php while ($order = $stmt->fetch()): ?>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-medium text-gray-900">#<?php echo $order['order_id']; ?></span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($order['service_name']); ?></div>
                                            <div class="text-sm text-gray-500">by <?php echo htmlspecialchars($order['provider_name']); ?></div>
                                            <?php if ($order['notes']): ?>
                                                <div class="text-xs text-gray-400 truncate max-w-xs"><?php echo htmlspecialchars($order['notes']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">Order: <?php echo date('d M Y', strtotime($order['order_date'])); ?></div>
                                            <div class="text-sm text-gray-500">Service: <?php echo date('d M Y', strtotime($order['service_date'])); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1.5 inline-flex text-xs font-medium rounded-full 
                                                <?php
                                                switch($order['status']) {
                                                    case 'pending':
                                                        echo 'bg-yellow-100 text-yellow-700 border border-yellow-200';
                                                        break;
                                                    case 'confirmed':
                                                        echo 'bg-blue-100 text-blue-700 border border-blue-200';
                                                        break;
                                                    case 'completed':
                                                        echo 'bg-green-100 text-green-700 border border-green-200';
                                                        break;
                                                    case 'cancelled':
                                                        echo 'bg-red-100 text-red-700 border border-red-200';
                                                        break;
                                                }
                                                ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="order_detail.php?id=<?php echo $order['order_id']; ?>" 
                                               class="text-blue-600 hover:text-blue-900 font-medium hover:underline">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No recent orders found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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

        // Sidebar toggle functionality
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        });
    </script>
</body>
</html>