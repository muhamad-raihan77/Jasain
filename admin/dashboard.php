<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

// Include database configuration
require_once '../includes/config.php';

// Fetch admin's full name
$stmt = $pdo->prepare("SELECT full_name FROM users WHERE user_id = ? AND role = 'admin'");
$stmt->execute([$_SESSION['user_id']]);
$admin = $stmt->fetch();
$adminName = $admin ? $admin['full_name'] : 'Admin';

// Fetch total users count and percentage
$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
$totalUsers = $stmt->fetch()['total_users'];

// Calculate percentage increase (example: comparing with last month)
$stmtLastMonth = $pdo->query("SELECT COUNT(*) as last_month_users FROM users WHERE created_at >= DATE_SUB(CURRENT_DATE, INTERVAL 1 MONTH)");
$lastMonthUsers = $stmtLastMonth->fetch()['last_month_users'];
$percentageIncrease = $totalUsers > 0 ? ($lastMonthUsers / $totalUsers) * 100 : 0;

// Fetch total services count
$stmt = $pdo->query("SELECT COUNT(*) as total_services FROM services");
$totalServices = $stmt->fetch()['total_services'];

// Calculate services increase from last month
$stmtLastMonthServices = $pdo->query("SELECT COUNT(*) as last_month_services FROM services WHERE created_at >= DATE_SUB(CURRENT_DATE, INTERVAL 1 MONTH)");
$lastMonthServices = $stmtLastMonthServices->fetch()['last_month_services'];
$servicesPercentageIncrease = $totalServices > 0 ? ($lastMonthServices / $totalServices) * 100 : 0;

// Fetch active orders count (pending and confirmed orders)
$stmt = $pdo->query("SELECT COUNT(*) as active_orders FROM orders WHERE status IN ('pending', 'confirmed')");
$activeOrders = $stmt->fetch()['active_orders'];

// Calculate orders increase from last month
$stmtLastMonthOrders = $pdo->query("SELECT COUNT(*) as last_month_orders FROM orders 
    WHERE status IN ('pending', 'confirmed') 
    AND order_date >= DATE_SUB(CURRENT_DATE, INTERVAL 1 MONTH)");
$lastMonthOrders = $stmtLastMonthOrders->fetch()['last_month_orders'];
$ordersPercentageIncrease = $activeOrders > 0 ? ($lastMonthOrders / $activeOrders) * 100 : 0;

// Fetch total earnings
$stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as total_earnings FROM earnings");
$totalEarnings = $stmt->fetch()['total_earnings'];

// Calculate earnings from last month
$stmtLastMonthEarnings = $pdo->query("SELECT COALESCE(SUM(amount), 0) as last_month_earnings FROM earnings 
    WHERE earning_date >= DATE_SUB(CURRENT_DATE, INTERVAL 1 MONTH)");
$lastMonthEarnings = $stmtLastMonthEarnings->fetch()['last_month_earnings'];
$earningsPercentageIncrease = $totalEarnings > 0 ? ($lastMonthEarnings / $totalEarnings) * 100 : 0;

// Fetch total payroll expenses
$stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as total_expenses FROM payroll WHERE status = 'paid'");
$totalExpenses = $stmt->fetch()['total_expenses'];

// Calculate expenses from last month
$stmtLastMonthExpenses = $pdo->query("SELECT COALESCE(SUM(amount), 0) as last_month_expenses FROM payroll 
    WHERE status = 'paid' 
    AND payment_date >= DATE_SUB(CURRENT_DATE, INTERVAL 1 MONTH)");
$lastMonthExpenses = $stmtLastMonthExpenses->fetch()['last_month_expenses'];
$expensesPercentageIncrease = $totalExpenses > 0 ? ($lastMonthExpenses / $totalExpenses) * 100 : 0;

// Fetch recent activities (latest 3 entries)
$recentActivities = [];

// Update the recent activities queries with time filtering
$timeFilter = "AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";

// Get recent user registrations with time filter
$stmtUsers = $pdo->query("
    SELECT 'user' as type, full_name, created_at 
    FROM users 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ORDER BY created_at DESC 
    LIMIT 3
");
$recentUsers = $stmtUsers->fetchAll();

// Get recent orders with time filter
$stmtOrders = $pdo->query("
    SELECT 'order' as type, o.order_date, u.full_name, s.service_name 
    FROM orders o 
    JOIN users u ON o.customer_id = u.user_id 
    JOIN services s ON o.service_id = s.service_id 
    WHERE o.order_date >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ORDER BY o.order_date DESC 
    LIMIT 3
");
$recentOrders = $stmtOrders->fetchAll();

// Get recent services with time filter
$stmtServices = $pdo->query("
    SELECT 'service' as type, service_name, created_at 
    FROM services 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ORDER BY created_at DESC 
    LIMIT 3
");
$recentServices = $stmtServices->fetchAll();

// Get recent earnings with time filter
$stmtEarnings = $pdo->query("
    SELECT 'earning' as type, e.amount, e.earning_date as activity_date, 
           u.full_name as provider_name, o.order_id
    FROM earnings e
    JOIN users u ON e.provider_id = u.user_id
    JOIN orders o ON e.order_id = o.order_id
    WHERE e.status = 'paid'
    AND e.earning_date >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ORDER BY e.earning_date DESC
    LIMIT 3
");
$recentEarnings = $stmtEarnings->fetchAll();

// Get recent payroll payments with time filter
$stmtPayroll = $pdo->query("
    SELECT 'payroll' as type, p.amount, p.payment_date as activity_date,
           u.full_name as provider_name, p.description
    FROM payroll p
    JOIN users u ON p.user_id = u.user_id
    WHERE p.status = 'paid'
    AND p.created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ORDER BY p.payment_date DESC
    LIMIT 3
");
$recentPayroll = $stmtPayroll->fetchAll();

// Combine all activities
$recentActivities = array_merge($recentUsers, $recentOrders, $recentServices, $recentEarnings, $recentPayroll);
usort($recentActivities, function($a, $b) {
    $dateA = isset($a['created_at']) ? $a['created_at'] : 
            (isset($a['order_date']) ? $a['order_date'] : $a['activity_date']);
    $dateB = isset($b['created_at']) ? $b['created_at'] : 
            (isset($b['order_date']) ? $b['order_date'] : $b['activity_date']);
    return strtotime($dateB) - strtotime($dateA);
});
$recentActivities = array_slice($recentActivities, 0, 5);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Jasain</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <head>
        <!-- Add after existing links -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <style>
            /* Enhanced animations */
            @keyframes slideInUp {
                from { transform: translateY(30px); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
    
            @keyframes fadeInScale {
                from { transform: scale(0.95); opacity: 0; }
                to { transform: scale(1); opacity: 1; }
            }
    
            @keyframes floatIcon {
                0% { transform: translateY(0); }
                50% { transform: translateY(-8px) scale(1.05); }
                100% { transform: translateY(0); }
            }
    
            .stats-card {
                animation: fadeInScale 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
                opacity: 0;
            }
    
            .stats-card:nth-child(1) { animation-delay: 0.1s; }
            .stats-card:nth-child(2) { animation-delay: 0.2s; }
            .stats-card:nth-child(3) { animation-delay: 0.3s; }
            .stats-card:nth-child(4) { animation-delay: 0.4s; }
    
            .stats-card:hover {
                transform: translateY(-5px) scale(1.02);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                background: linear-gradient(145deg, #ffffff, #f8fafc);
            }
    
            .stats-icon {
                animation: floatIcon 3s ease-in-out infinite;
            }
    
            .activity-item {
                animation: slideInUp 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
                opacity: 0;
            }
    
            .activity-item:nth-child(1) { animation-delay: 0.5s; }
            .activity-item:nth-child(2) { animation-delay: 0.6s; }
            .activity-item:nth-child(3) { animation-delay: 0.7s; }
    
            .activity-item:hover {
                transform: scale(1.02) translateX(10px);
                background: linear-gradient(145deg, #ffffff, #f1f5f9);
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            }
    
            .welcome-section {
                animation: fadeInScale 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            }
    
            .stat-value {
                background-size: 200% auto;
                animation: shimmer 2s linear infinite;
            }
    
            @keyframes shimmer {
                to { background-position: 200% center; }
            }
        </style>
    </head>
    
    <!-- At the end of body tag, before closing -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50
        });
    
        // Add smooth transitions for stat counters
        const statValues = document.querySelectorAll('.stat-value');
        statValues.forEach(stat => {
            const finalValue = parseInt(stat.textContent.replace(/[^0-9]/g, ''));
            let startValue = 0;
            const duration = 1500;
            const increment = finalValue / (duration / 16);
            
            const counter = setInterval(() => {
                startValue += increment;
                if (startValue >= finalValue) {
                    stat.textContent = finalValue.toLocaleString();
                    clearInterval(counter);
                } else {
                    stat.textContent = Math.floor(startValue).toLocaleString();
                }
            }, 16);
        });
    </script>
</head>
</body class="bg-gray-50">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64"> <!-- Changed from main-content back to ml-64 for proper sidebar spacing -->
        <?php include 'components/header.php'; ?>
        
        <main class="p-8">
            <style>
                @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
                
                body {
                    font-family: 'Plus Jakarta Sans', sans-serif;
                    background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
                }
            
                .stats-card {
                    @apply bg-white/90 rounded-3xl shadow-xl p-8 border border-gray-100;
                    backdrop-filter: blur(20px);
                    animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
                    transform: translateY(0);
                    transition: all 0.3s ease;
                }
            
                .stats-card:hover {
                    transform: translateY(-5px) scale(1.02);
                    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
                    background: linear-gradient(145deg, #ffffff, #f8fafc);
                }
            
                .stats-icon {
                    @apply p-5 rounded-2xl transition-all duration-500;
                    background: linear-gradient(135deg, rgba(255,255,255,0.8), rgba(255,255,255,0.4));
                    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
                    animation: float 3s ease-in-out infinite;
                }
            
                @keyframes float {
                    0%, 100% { transform: translateY(0); }
                    50% { transform: translateY(-8px); }
                }
            
                .welcome-section {
                    background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.8));
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(255,255,255,0.5);
                    animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);
                }
            
                .activity-item {
                    @apply p-6 rounded-2xl transition-all duration-300;
                    background: linear-gradient(145deg, #ffffff, #f8fafc);
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                }
            
                .activity-item:hover {
                    transform: scale(1.02) translateX(10px);
                    background: linear-gradient(145deg, #ffffff, #f1f5f9);
                    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
                }
            
                .activity-icon {
                    @apply p-4 rounded-2xl;
                    background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.4));
                    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
                }
            
                .stat-value {
                    @apply text-4xl font-bold;
                    background: linear-gradient(to right, #1e40af, #3b82f6);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                }
            
                .stat-label {
                    @apply text-sm font-medium uppercase tracking-wider text-gray-600;
                }
            
                .view-all-btn {
                    @apply px-6 py-3 rounded-2xl font-medium transition-all duration-300;
                    background: linear-gradient(135deg, #3b82f6, #1e40af);
                    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
                }
            
                .view-all-btn:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
                }
            </style>
            
            <!-- Update the welcome section -->
            <div class="welcome-section mb-8 p-8 rounded-3xl">
                <h1 class="text-5xl font-bold bg-gradient-to-r from-blue-700 to-indigo-700 text-transparent bg-clip-text mb-3">
                    Welcome back, <?php echo htmlspecialchars($adminName); ?>!
                </h1>
                <p class="text-gray-600 text-lg">Here's your platform overview for today.</p>
            </div>
            
            <!-- Update the stats cards grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-green-500">+<?php echo number_format($percentageIncrease, 1); ?>%</span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">Total Users</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $totalUsers; ?></p>
                    <p class="text-sm text-gray-500 mt-2">
                        <span class="text-green-500"><i class="fas fa-arrow-up text-xs mr-1"></i><?php echo $lastMonthUsers; ?></span>
                        vs last month
                    </p>
                </div>
            
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-cogs text-purple-600 text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-green-500">+<?php echo number_format($servicesPercentageIncrease, 1); ?>%</span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">Total Services</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $totalServices; ?></p>
                    <p class="text-sm text-gray-500 mt-2">
                        <span class="text-green-500"><i class="fas fa-arrow-up text-xs mr-1"></i><?php echo $lastMonthServices; ?></span>
                        vs last month
                    </p>
                </div>
            
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-shopping-cart text-yellow-600 text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-yellow-500">+<?php echo number_format($ordersPercentageIncrease, 1); ?>%</span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">Active Orders</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $activeOrders; ?></p>
                    <p class="text-sm text-gray-500 mt-2">
                        <span class="text-yellow-500"><i class="fas fa-arrow-right text-xs mr-1"></i><?php echo $lastMonthOrders; ?></span>
                        vs last month
                    </p>
                </div>
            
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-green-500">+<?php echo number_format($earningsPercentageIncrease, 1); ?>%</span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">Total Revenue</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-1">Rp <?php echo number_format($totalEarnings - $totalExpenses, 0, ',', '.'); ?></p>
                    <p class="text-sm text-gray-500 mt-2">
                        <span class="text-green-500"><i class="fas fa-arrow-up text-xs mr-1"></i><?php echo number_format($lastMonthEarnings - $lastMonthExpenses, 0, ',', '.'); ?></span>
                        vs last month
                    </p>
                </div>
            
                <!-- Add new expenses card -->
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-red-100 rounded-lg">
                            <i class="fas fa-wallet text-red-600 text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-red-500">+<?php echo number_format($expensesPercentageIncrease, 1); ?>%</span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">Total Expenses</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-1">Rp <?php echo number_format($totalExpenses, 0, ',', '.'); ?></p>
                    <p class="text-sm text-gray-500 mt-2">
                        <span class="text-red-500"><i class="fas fa-arrow-down text-xs mr-1"></i>Rp <?php echo number_format($lastMonthExpenses, 0, ',', '.'); ?></span>
                        vs last month
                    </p>
                </div>
            </div>
            
            <!-- Recent Activity Section -->
            <div class="mt-8 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Recent Activity</h2>
                    <a href="activities.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
                </div>
                <div class="space-y-4">
                    <?php foreach ($recentActivities as $activity): ?>
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-300">
                            <div class="p-3 <?php 
                                echo match($activity['type']) {
                                    'user' => 'bg-blue-100',
                                    'order' => 'bg-green-100',
                                    'service' => 'bg-purple-100',
                                    'earning' => 'bg-emerald-100',
                                    'payroll' => 'bg-red-100',
                                    default => 'bg-gray-100'
                                }; 
                                ?> rounded-full mr-4">
                                <i class="fas <?php 
                                    echo match($activity['type']) {
                                        'user' => 'fa-user-plus text-blue-600',
                                        'order' => 'fa-shopping-bag text-green-600',
                                        'service' => 'fa-cog text-purple-600',
                                        'earning' => 'fa-money-bill-wave text-emerald-600',
                                        'payroll' => 'fa-file-invoice-dollar text-red-600',
                                        default => 'fa-circle text-gray-600'
                                    };
                                ?>"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">
                                    <?php
                                    switch ($activity['type']) {
                                        case 'user':
                                            echo "New user: " . htmlspecialchars($activity['full_name']);
                                            break;
                                        case 'order':
                                            echo "New order: " . htmlspecialchars($activity['service_name']) . " by " . htmlspecialchars($activity['full_name']);
                                            break;
                                        case 'service':
                                            echo "New service: " . htmlspecialchars($activity['service_name']);
                                            break;
                                        case 'earning':
                                            echo "Payment received: Rp " . number_format($activity['amount'], 0, ',', '.') . 
                                                 " from Order #" . htmlspecialchars($activity['order_id']) . 
                                                 " (" . htmlspecialchars($activity['provider_name']) . ")";
                                            break;
                                        case 'payroll':
                                            echo "Payroll payment: Rp " . number_format($activity['amount'], 0, ',', '.') . 
                                                 " to " . htmlspecialchars($activity['provider_name']);
                                            break;
                                    }
                                    ?>
                                </p>
                                <p class="text-xs text-gray-500">
                                    <?php
                                    $timestamp = isset($activity['created_at']) ? strtotime($activity['created_at']) : 
                                              (isset($activity['order_date']) ? strtotime($activity['order_date']) : 
                                               strtotime($activity['activity_date']));
                                    $timeAgo = time() - $timestamp;
                                    
                                    if ($timeAgo < 60) {
                                        echo "Just now";
                                    } elseif ($timeAgo < 3600) {
                                        echo floor($timeAgo/60) . " minutes ago";
                                    } elseif ($timeAgo < 86400) {
                                        echo floor($timeAgo/3600) . " hours ago";
                                    } else {
                                        echo floor($timeAgo/86400) . " days ago";
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Add responsive menu toggle for mobile -->
    <script>
        if (window.innerWidth < 768) {
            document.querySelector('.ml-64').classList.remove('ml-64');
        }
        window.addEventListener('resize', () => {
            if (window.innerWidth < 768) {
                document.querySelector('.ml-64')?.classList.remove('ml-64');
            } else {
                document.querySelector('.main-content')?.classList.add('ml-64');
            }
        });
    </script>
</body>
</html>