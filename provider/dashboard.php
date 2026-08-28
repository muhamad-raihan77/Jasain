<?php
session_start();
require_once '../includes/config.php';

// Helper functions
function getStatusColor($status) {
    switch($status) {
        case 'pending':
            return 'orange';
        case 'confirmed':
            return 'blue';
        case 'completed':
            return 'green';
        case 'cancelled':
            return 'red';
        default:
            return 'gray';
    }
}

function getStatusIcon($status) {
    switch($status) {
        case 'pending':
            return 'clock';
        case 'confirmed':
            return 'check-circle';
        case 'completed':
            return 'check-double';
        case 'cancelled':
            return 'times-circle';
        default:
            return 'circle';
    }
}

function getTimeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return "Just now";
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . " min" . ($mins > 1 ? "s" : "") . " ago";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
    } else {
        $days = floor($diff / 86400);
        return $days . " day" . ($days > 1 ? "s" : "") . " ago";
    }
}

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header('Location: ../user/login.php');
    exit();
}

$provider_id = $_SESSION['user_id'];

// Get active services count
$stmt = $pdo->prepare("SELECT COUNT(*) as active_services FROM services WHERE provider_id = ? AND status = 'available'");
$stmt->execute([$provider_id]);
$active_services = (int)$stmt->fetchColumn();

// Get total services count for progress bar
$stmt = $pdo->prepare("SELECT COUNT(*) as total_services FROM services WHERE provider_id = ?");
$stmt->execute([$provider_id]);
$total_services = (int)$stmt->fetchColumn();

// Calculate progress percentage
$progress_percentage = $total_services > 0 ? ($active_services / $total_services) * 100 : 0;

// Get total earnings for current month
$stmt = $pdo->prepare("SELECT COALESCE(SUM(e.amount), 0) as total_earnings
                       FROM earnings e
                       WHERE e.provider_id = ?
                       AND e.status = 'paid'
                       AND MONTH(e.earning_date) = MONTH(CURRENT_DATE())
                       AND YEAR(e.earning_date) = YEAR(CURRENT_DATE())");
$stmt->execute([$provider_id]);
$total_earnings = (float)$stmt->fetchColumn();

// Get pending orders count
$stmt = $pdo->prepare("SELECT COUNT(*) as pending_orders 
                       FROM orders o 
                       JOIN services s ON o.service_id = s.service_id 
                       WHERE s.provider_id = ? 
                       AND o.status = 'pending'");
$stmt->execute([$provider_id]);
$pending_orders = (int)$stmt->fetchColumn();

// Get recent activities (orders)
$stmt = $pdo->prepare("SELECT o.order_id, o.order_date, o.status, s.service_name 
                       FROM orders o 
                       JOIN services s ON o.service_id = s.service_id 
                       WHERE s.provider_id = ? 
                       ORDER BY o.order_date DESC 
                       LIMIT 5");
$stmt->execute([$provider_id]);
$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Dashboard - Jasain</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Add AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200">
    <?php include 'components/header.php'; ?>
    
    <div class="flex">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-4xl font-bold mb-8 text-gray-800 border-b pb-4 flex items-center" data-aos="fade-right">
                    <i class="fas fa-chart-line mr-4 text-blue-500"></i>
                    Welcome to Your Dashboard
                </h1>
                
                <!-- Dashboard Content -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 transform hover:-translate-y-2" data-aos="zoom-in" data-aos-delay="100">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-semibold text-gray-700">Active Services</h2>
                            <div class="p-3 bg-blue-100 rounded-full">
                                <i class="fas fa-briefcase text-blue-500 text-2xl"></i>
                            </div>
                        </div>
                        <p class="text-4xl font-bold text-blue-600 animate-pulse"><?php echo $active_services; ?></p>
                        <p class="text-gray-500 mt-2 text-sm">Services currently active</p>
                        <div class="mt-4 h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-1 bg-blue-500 rounded-full" style="width: <?php echo $progress_percentage; ?>%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2 text-right"><?php echo $active_services; ?> of <?php echo $total_services; ?> services</p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 transform hover:-translate-y-2" data-aos="zoom-in" data-aos-delay="200">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-semibold text-gray-700">Pending Orders</h2>
                            <div class="p-3 bg-orange-100 rounded-full">
                                <i class="fas fa-clock text-orange-500 text-2xl"></i>
                            </div>
                        </div>
                        <p class="text-4xl font-bold text-orange-600"><?php echo $pending_orders; ?></p>
                        <p class="text-gray-500 mt-2 text-sm">Orders waiting for action</p>
                        <div class="mt-4 h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-1 bg-orange-500 rounded-full animate-pulse"></div>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 transform hover:-translate-y-2" data-aos="zoom-in" data-aos-delay="300">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-semibold text-gray-700">Total Earnings</h2>
                            <div class="p-3 bg-green-100 rounded-full">
                                <i class="fas fa-wallet text-green-500 text-2xl"></i>
                            </div>
                        </div>
                        <p class="text-4xl font-bold text-green-600">Rp <?php echo number_format($total_earnings, 0, ',', '.'); ?></p>
                        <p class="text-gray-500 mt-2 text-sm">Total earnings this month</p>
                        <div class="mt-4 h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-1 bg-green-500 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Section -->
                <div class="mt-12" data-aos="fade-up" data-aos-delay="400">
                    <h2 class="text-2xl font-semibold mb-6 text-gray-800 flex items-center">
                        <i class="fas fa-history mr-3 text-purple-500"></i>
                        Recent Activity
                    </h2>
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                        <div class="space-y-4">
                            <?php if (empty($activities)): ?>
                                <p class="text-gray-400 text-center py-4">No recent activity.</p>
                            <?php else: ?>
                                <?php foreach($activities as $activity): ?>
                                    <div class="flex items-center p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors duration-300 rounded-lg">
                                        <div class="bg-<?php echo getStatusColor($activity['status']); ?>-100 p-3 rounded-full mr-4">
                                            <i class="fas fa-<?php echo getStatusIcon($activity['status']); ?> text-<?php echo getStatusColor($activity['status']); ?>-500"></i>
                                        </div>
                                        <div class="flex-grow">
                                            <h3 class="font-medium text-gray-800"><?php echo ucfirst($activity['status']); ?> Order</h3>
                                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($activity['service_name']); ?></p>
                                        </div>
                                        <span class="ml-auto text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                                            <?php echo getTimeAgo($activity['order_date']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <?php include 'components/footer.php'; ?>

    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>
</html>