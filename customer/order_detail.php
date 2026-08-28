<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

// Get order ID from URL
if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit();
}

$order_id = $_GET['id'];

// Fetch order details with related information
$stmt = $pdo->prepare("
    SELECT 
        o.*,
        s.service_name,
        s.description as service_description,
        s.price,
        s.status as service_status,
        sc.category_name,
        u.full_name as provider_name,
        u.email as provider_email,
        u.phone_number as provider_phone,
        e.status as payment_status,
        e.earning_date as payment_date
    FROM orders o
    LEFT JOIN services s ON o.service_id = s.service_id
    LEFT JOIN service_categories sc ON s.category_id = sc.category_id
    LEFT JOIN users u ON s.provider_id = u.user_id
    LEFT JOIN earnings e ON o.order_id = e.order_id
    WHERE o.order_id = ? AND o.customer_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

// If order not found or doesn't belong to customer, redirect
if (!$order) {
    header('Location: orders.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Detail #<?php echo $order['order_id']; ?> - Customer Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .status-badge {
            transition: all 0.3s ease;
        }
        .status-badge:hover {
            transform: scale(1.05);
        }
        .detail-section {
            transition: all 0.3s ease;
        }
        .detail-section:hover {
            background-color: #f8fafc;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64 min-h-screen">
        <?php include 'components/header.php'; ?>
        
        <main class="p-8">
            <div class="max-w-4xl mx-auto">
                <!-- Order Header -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 mb-8 card-hover" data-aos="fade-up">
                    <div class="flex justify-between items-start mb-6">
                        <div class="animate-fade-in" style="animation-delay: 0.1s">
                            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 text-transparent bg-clip-text mb-2">
                                Order #<?php echo $order['order_id']; ?>
                            </h1>
                            <p class="text-gray-600 flex items-center gap-2">
                                <i class="fas fa-calendar-alt text-blue-500"></i>
                                <?php echo date('d M Y H:i', strtotime($order['order_date'])); ?>
                            </p>
                        </div>
                        <span class="status-badge px-4 py-2 rounded-full text-sm font-semibold shadow-sm <?php
                            switch($order['status']) {
                                case 'pending':
                                    echo 'bg-gradient-to-r from-yellow-200 to-yellow-100 text-yellow-800';
                                    break;
                                case 'confirmed':
                                    echo 'bg-gradient-to-r from-blue-200 to-blue-100 text-blue-800';
                                    break;
                                case 'completed':
                                    echo 'bg-gradient-to-r from-green-200 to-green-100 text-green-800';
                                    break;
                                case 'cancelled':
                                    echo 'bg-gradient-to-r from-red-200 to-red-100 text-red-800';
                                    break;
                            }
                        ?>">
                            <i class="fas fa-circle text-xs mr-1"></i>
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>

                    <!-- Service Details -->
                    <div class="border-t border-gray-200 pt-6 mb-6 detail-section rounded-xl" data-aos="fade-up" data-aos-delay="200">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-cube text-blue-500"></i>
                            Service Details
                        </h2>
                        <div class="bg-gray-50 rounded-xl p-6 shadow-inner">
                            <div class="grid grid-cols-2 gap-6">
                                <div class="animate-fade-in" style="animation-delay: 0.2s">
                                    <p class="text-sm text-gray-600 mb-1">Service Name</p>
                                    <p class="font-medium text-gray-800 flex items-center gap-2">
                                        <i class="fas fa-tag text-blue-400"></i>
                                        <?php echo htmlspecialchars($order['service_name']); ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Category</p>
                                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['category_name']); ?></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Service Date</p>
                                    <p class="font-medium text-gray-800"><?php echo date('d M Y', strtotime($order['service_date'])); ?></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Amount</p>
                                    <p class="font-medium text-gray-800">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></p>
                                </div>
                            </div>
                            <?php if ($order['notes']): ?>
                                <div class="mt-4">
                                    <p class="text-sm text-gray-600 mb-1">Notes</p>
                                    <p class="text-gray-800"><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Provider Details -->
                    <div class="border-t border-gray-200 pt-6 mb-6 detail-section rounded-xl" data-aos="fade-up" data-aos-delay="300">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-user text-blue-500"></i>
                            Provider Details
                        </h2>
                        <div class="bg-gray-50 rounded-xl p-6 shadow-inner hover:bg-gray-100 transition-colors">
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Name</p>
                                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['provider_name']); ?></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Email</p>
                                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['provider_email']); ?></p>
                                </div>
                                <?php if ($order['provider_phone']): ?>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Phone</p>
                                        <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['provider_phone']); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Status -->
                    <div class="border-t border-gray-200 pt-6 detail-section rounded-xl" data-aos="fade-up" data-aos-delay="400">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-credit-card text-blue-500"></i>
                            Payment Information
                        </h2>
                        <div class="bg-gray-50 rounded-xl p-6 shadow-inner">
                            <div class="flex items-center justify-between">
                                <div class="animate-fade-in" style="animation-delay: 0.3s">
                                    <p class="text-sm text-gray-600 mb-1">Payment Status</p>
                                    <p class="font-medium flex items-center gap-2 <?php echo $order['payment_status'] === 'paid' ? 'text-green-600' : 'text-yellow-600'; ?>">
                                        <i class="fas <?php echo $order['payment_status'] === 'paid' ? 'fa-check-circle' : 'fa-clock'; ?>"></i>
                                        <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?>
                                    </p>
                                </div>
                                <?php if ($order['status'] === 'completed' && (!isset($order['payment_status']) || $order['payment_status'] !== 'paid')): ?>
                                    <a href="payment.php?order_id=<?php echo $order['order_id']; ?>" 
                                       class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-md hover:shadow-lg transform hover:scale-105">
                                        Process Payment
                                    </a>
                                <?php endif; ?>
                                <?php if (isset($order['payment_status']) && $order['payment_status'] === 'paid'): ?>
                                    <a href="receipt.php?order_id=<?php echo $order['order_id']; ?>" 
                                       class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-2 hover:scale-105 transition-transform">
                                        <i class="fas fa-download"></i>
                                        View Receipt
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between items-center" data-aos="fade-up" data-aos-delay="500">
                    <a href="orders.php" 
                       class="text-gray-600 hover:text-gray-800 flex items-center gap-2 hover:scale-105 transition-transform">
                        <i class="fas fa-arrow-left"></i>
                        Back to Orders
                    </a>
                    <?php if ($order['status'] === 'pending'): ?>
                        <button onclick="cancelOrder(<?php echo $order['order_id']; ?>)" 
                                class="text-red-600 hover:text-red-800 font-medium flex items-center gap-2 hover:scale-105 transition-transform">
                            <i class="fas fa-times-circle"></i>
                            Cancel Order
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-cubic'
        });

        function cancelOrder(orderId) {
            if (confirm('Are you sure you want to cancel this order?')) {
                window.location.href = `actions/cancel_order.php?id=${orderId}`;
            }
        }

        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        });
    </script>
</body>
</html>