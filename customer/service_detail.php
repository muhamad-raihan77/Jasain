<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

// Get service ID from URL
$service_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Fetch service details with provider information
$stmt = $pdo->prepare("
    SELECT 
        s.*,
        u.full_name as provider_name,
        u.email as provider_email,
        c.category_name,
        COUNT(DISTINCT o.order_id) as total_orders,
        AVG(r.rating) as average_rating,
        COUNT(DISTINCT r.review_id) as total_reviews
    FROM services s
    LEFT JOIN users u ON s.provider_id = u.user_id
    LEFT JOIN service_categories c ON s.category_id = c.category_id
    LEFT JOIN orders o ON s.service_id = o.service_id
    LEFT JOIN reviews r ON o.order_id = r.order_id
    WHERE s.service_id = ? AND s.status = 'available'
    GROUP BY s.service_id
");
$stmt->execute([$service_id]);
$service = $stmt->fetch();

// If service not found or unavailable, redirect
if (!$service) {
    header('Location: ../services/list.php');
    exit();
}

// Fetch recent reviews
$stmt = $pdo->prepare("
    SELECT 
        r.*,
        u.full_name as customer_name
    FROM reviews r
    JOIN orders o ON r.order_id = o.order_id
    JOIN users u ON o.customer_id = u.user_id
    WHERE o.service_id = ?
    ORDER BY r.review_date DESC
    LIMIT 5
");
$stmt->execute([$service_id]);
$reviews = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service['service_name']); ?> - Jasain</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'components/header.php'; ?>

    <main class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="p-8">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                                <?php echo htmlspecialchars($service['service_name']); ?>
                            </h1>
                            <p class="text-gray-500 mb-4">
                                <i class="fas fa-tag mr-2"></i>
                                <?php echo htmlspecialchars($service['category_name']); ?>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-3xl font-bold text-blue-600">
                                Rp <?php echo number_format($service['price'], 0, ',', '.'); ?>
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6 mt-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Description</h2>
                        <p class="text-gray-600 leading-relaxed">
                            <?php echo nl2br(htmlspecialchars($service['description'])); ?>
                        </p>
                    </div>

                    <div class="border-t border-gray-100 pt-6 mt-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Provider Information</h2>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-medium text-xl">
                                    <?php echo substr($service['provider_name'], 0, 1); ?>
                                </span>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-medium text-gray-800">
                                    <?php echo htmlspecialchars($service['provider_name']); ?>
                                </h3>
                                <p class="text-gray-500 text-sm">
                                    <?php echo $service['total_orders']; ?> orders completed
                                </p>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($reviews)): ?>
                    <div class="border-t border-gray-100 pt-6 mt-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Recent Reviews</h2>
                        <div class="space-y-4">
                            <?php foreach ($reviews as $review): ?>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            <?php echo htmlspecialchars($review['customer_name']); ?>
                                        </p>
                                        <p class="text-gray-600 text-sm mt-1">
                                            <?php echo htmlspecialchars($review['comment']); ?>
                                        </p>
                                    </div>
                                    <div class="flex items-center">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="text-gray-400 text-xs mt-2">
                                    <?php echo date('d M Y', strtotime($review['review_date'])); ?>
                                </p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="border-t border-gray-100 pt-6 mt-6">
                        <a href="../booking/create.php?service_id=<?php echo $service['service_id']; ?>" 
                           class="block w-full bg-blue-600 text-white text-center py-4 rounded-xl font-medium hover:bg-blue-700 transition-colors duration-300">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>
</body>
</html>