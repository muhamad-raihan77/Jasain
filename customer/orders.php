<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

// Fetch orders for the current customer with service and provider details
$stmt = $pdo->prepare("
    SELECT 
        o.*,
        s.service_name,
        s.price,
        s.description as service_description,
        s.status as service_status,
        u.full_name as provider_name,
        u.email as provider_email,
        u.phone_number as provider_phone,
        COALESCE(e.status, 'pending') as payment_status,
        r.rating,
        r.comment,
        r.review_date
    FROM orders o
    LEFT JOIN services s ON o.service_id = s.service_id
    LEFT JOIN users u ON s.provider_id = u.user_id
    LEFT JOIN earnings e ON o.order_id = e.order_id
    LEFT JOIN reviews r ON o.order_id = r.order_id
    WHERE o.customer_id = ?
    ORDER BY o.order_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Customer Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .status-pulse {
            animation: statusPulse 2s infinite;
        }

        @keyframes statusPulse {
            0% { opacity: 1; }
            50% { opacity: 0.6; }
            100% { opacity: 1; }
        }

        .hover-scale {
            transition: transform 0.2s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.05);
        }

        .gradient-text {
            background: linear-gradient(45deg, #3B82F6, #6366F1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .shimmer {
            background: linear-gradient(
                90deg,
                rgba(255,255,255,0) 0%,
                rgba(255,255,255,0.2) 50%,
                rgba(255,255,255,0) 100%
            );
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'components/header.php'; ?>
    <?php include 'components/sidebar.php'; ?>

    <main class="lg:ml-64 p-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-8" data-aos="fade-down">
                <h1 class="text-3xl font-bold gradient-text">My Orders</h1>
            </div>

            <?php if (empty($orders)): ?>
                <div class="bg-white rounded-xl shadow-lg p-8 text-center" data-aos="fade-up">
                    <div class="text-gray-500 mb-6">
                        <i class="fas fa-shopping-cart text-5xl mb-4 text-blue-500"></i>
                        <p class="text-lg">You haven't placed any orders yet.</p>
                    </div>
                    <a href="../services/list.php" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 hover-scale">
                        <i class="fas fa-search mr-2"></i>
                        Browse Services
                    </a>
                </div>
            <?php else: ?>
                <div class="grid gap-6">
                    <?php foreach ($orders as $index => $order): ?>
                        <div class="bg-white rounded-2xl shadow-lg card-hover border border-gray-100" 
                             data-aos="fade-up" 
                             data-aos-delay="<?php echo $index * 100; ?>">
                            <div class="p-6">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-6">
                                    <div class="flex items-start space-x-4">
                                        <div class="p-3 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-500 text-white">
                                            <i class="fas fa-box text-xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-semibold text-gray-800 hover:text-blue-600 transition-colors">
                                                <?php echo htmlspecialchars($order['service_name']); ?>
                                            </h3>
                                            <p class="text-gray-500 flex items-center gap-2">
                                                <span class="font-medium">Order #<?php echo str_pad($order['order_id'], 8, '0', STR_PAD_LEFT); ?></span>
                                                <span class="text-gray-300">•</span>
                                                <span><?php echo date('d M Y', strtotime($order['order_date'])); ?></span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:items-end gap-2">
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
                                            <?php
                                            switch($order['status']) {
                                                case 'pending':
                                                    echo 'bg-yellow-50 text-yellow-700 border border-yellow-200';
                                                    break;
                                                case 'confirmed':
                                                    echo 'bg-blue-50 text-blue-700 border border-blue-200';
                                                    break;
                                                case 'completed':
                                                    echo 'bg-green-50 text-green-700 border border-green-200';
                                                    break;
                                                case 'cancelled':
                                                    echo 'bg-red-50 text-red-700 border border-red-200';
                                                    break;
                                            }
                                            ?>">
                                            <i class="fas fa-circle text-xs mr-2 <?php echo $order['status'] === 'completed' ? 'animate-pulse' : ''; ?>"></i>
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                        <p class="text-2xl font-bold text-gray-800">
                                            Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="grid md:grid-cols-2 gap-6 p-4 bg-gray-50 rounded-xl mb-6">
                                    <div class="space-y-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                                                <i class="fas fa-user text-purple-500"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-500">Provider</p>
                                                <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['provider_name']); ?></p>
                                            </div>
                                        </div>
                                        <?php if ($order['status'] === 'confirmed' || $order['status'] === 'completed'): ?>
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                    <i class="fas fa-envelope text-blue-500"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm text-gray-500">Email</p>
                                                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['provider_email']); ?></p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                                    <i class="fas fa-phone text-green-500"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm text-gray-500">Phone</p>
                                                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['provider_phone']); ?></p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-800 mb-3">Service Details</h4>
                                        <p class="text-gray-600 bg-white p-4 rounded-lg border border-gray-100">
                                            <?php echo htmlspecialchars($order['service_description']); ?>
                                        </p>
                                    </div>
                                </div>
                                
                                <?php if ($order['status'] === 'completed'): ?>
                                    <div class="border-t border-gray-100 pt-6 mt-6">
                                        <div class="bg-gradient-to-r from-blue-50 via-indigo-50 to-purple-50 rounded-xl p-6">
                                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                                <div class="flex items-center gap-4">
                                                    <div class="p-3 rounded-full bg-white shadow-sm">
                                                        <i class="fas fa-credit-card text-blue-500 text-xl"></i>
                                                    </div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800">Payment Status</h4>
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium mt-1
                                                            <?php echo ($order['payment_status'] ?? 'pending') === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                                                            <i class="fas fa-circle text-xs mr-2"></i>
                                                            <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                
                                                <?php if ($order['payment_status'] === 'pending'): ?>
                                                    <div class="w-full md:w-auto text-center md:text-right">
                                                        <p class="text-sm text-gray-600 mb-2">Amount Due</p>
                                                        <p class="text-2xl font-bold text-gray-800 mb-3">
                                                            Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>
                                                        </p>
                                                        <a href="payment.php?order_id=<?php echo $order['order_id']; ?>"
                                                               class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-md hover:shadow-lg w-full md:w-auto">
                                                            <span>Process Payment</span>
                                                            <i class="fas fa-arrow-right ml-2"></i>
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($order['payment_status'] === 'paid'): ?>
                                                    <div class="w-full md:w-auto">
                                                        <button onclick="printReceipt(<?php echo $order['order_id']; ?>)" 
                                                                class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white font-medium transition-all duration-300 shadow-md hover:shadow-lg w-full md:w-auto">
                                                            <i class="fas fa-print mr-2"></i>
                                                            Print Receipt
                                                        </button>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                
                                        <?php if ($order['payment_status'] === 'paid'): ?>
                                            <div class="mt-6">
                                                <div class="flex items-center gap-3 mb-4">
                                                    <div class="p-2 rounded-lg bg-yellow-100">
                                                        <i class="fas fa-star text-yellow-500"></i>
                                                    </div>
                                                    <h4 class="text-lg font-semibold text-gray-800">Service Review</h4>
                                                </div>
                                
                                                <?php if (isset($order['rating'])): ?>
                                                    <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                                                        <div class="flex items-center justify-between mb-4">
                                                            <div class="flex items-center gap-2">
                                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                    <i class="fas fa-star <?php echo $i <= $order['rating'] ? 'text-yellow-400' : 'text-gray-200'; ?> text-lg"></i>
                                                                <?php endfor; ?>
                                                            </div>
                                                            <span class="text-sm text-gray-500">
                                                                <i class="far fa-calendar-alt mr-1"></i>
                                                                <?php echo date('d F Y', strtotime($order['review_date'])); ?>
                                                            </span>
                                                        </div>
                                                        <p class="text-gray-700 leading-relaxed"><?php echo htmlspecialchars($order['comment']); ?></p>
                                                    </div>
                                                <?php else: ?>
                                                    <form action="submit-review.php" method="POST" class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                                        
                                                        <div class="mb-6">
                                                            <label class="block text-sm font-medium text-gray-700 mb-3">Rate your experience</label>
                                                            <div class="flex gap-4">
                                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                    <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" class="hidden peer">
                                                                    <label for="star<?php echo $i; ?>" 
                                                                           class="cursor-pointer text-3xl text-gray-200 hover:text-yellow-400 peer-checked:text-yellow-400 transition-all duration-200">
                                                                        <i class="fas fa-star"></i>
                                                                    </label>
                                                                <?php endfor; ?>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="mb-6">
                                                            <label class="block text-sm font-medium text-gray-700 mb-3">Share your experience</label>
                                                            <textarea name="comment" 
                                                                    rows="4" 
                                                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 resize-none"
                                                                    placeholder="Tell us what you think about this service..."></textarea>
                                                        </div>
                                                        
                                                        <button type="submit" 
                                                                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-6 rounded-xl hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-300 font-medium shadow-md hover:shadow-lg">
                                                            Submit Review
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true
        });

        function cancelOrder(orderId) {
            if (confirm('Are you sure you want to cancel this order?')) {
                window.location.href = `cancel-order.php?id=${orderId}`;
            }
        }

        function deleteOrder(orderId) {
            if (confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
                window.location.href = `delete-order.php?id=${orderId}`;
            }
        }

        function editOrder(orderId, serviceDate, notes) {
            const newServiceDate = prompt('Enter new service date (YYYY-MM-DD):', serviceDate);
            if (!newServiceDate) return;

            const newNotes = prompt('Enter new notes:', notes);
            if (newNotes === null) return;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'edit-order.php';

            const fields = {
                'order_id': orderId,
                'service_date': newServiceDate,
                'notes': newNotes
            };

            for (const [key, value] of Object.entries(fields)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        }

        // Add star rating functionality
        document.addEventListener('DOMContentLoaded', function() {
            const ratingInputs = document.querySelectorAll('input[name="rating"]');
            const starLabels = document.querySelectorAll('label[for^="star"]');

            ratingInputs.forEach((input) => {
                input.addEventListener('change', function() {
                    const rating = this.value;
                    starLabels.forEach((label, index) => {
                        if (index < rating) {
                            label.querySelector('i').classList.add('text-yellow-400');
                            label.querySelector('i').classList.remove('text-gray-200');
                        } else {
                            label.querySelector('i').classList.remove('text-yellow-400');
                            label.querySelector('i').classList.add('text-gray-200');
                        }
                    });
                });
            });

            // Hover effect
            starLabels.forEach((label, index) => {
                label.addEventListener('mouseenter', () => {
                    starLabels.forEach((l, i) => {
                        if (i <= index) {
                            l.querySelector('i').classList.add('text-yellow-400');
                            l.querySelector('i').classList.remove('text-gray-200');
                        }
                    });
                });

                label.addEventListener('mouseleave', () => {
                    starLabels.forEach((l) => {
                        const input = document.querySelector(`#${l.getAttribute('for')}`);
                        if (!input.checked) {
                            l.querySelector('i').classList.remove('text-yellow-400');
                            l.querySelector('i').classList.add('text-gray-200');
                        }
                    });
                    
                    // Restore checked stars
                    ratingInputs.forEach((input) => {
                        if (input.checked) {
                            const rating = input.value;
                            starLabels.forEach((l, i) => {
                                if (i < rating) {
                                    l.querySelector('i').classList.add('text-yellow-400');
                                    l.querySelector('i').classList.remove('text-gray-200');
                                }
                            });
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>

/</body>
    <script>
        function printReceipt(orderId) {
            window.open(`receipt.php?order_id=${orderId}`, '_blank', 'width=800,height=600');
        }
    </script>
</body>