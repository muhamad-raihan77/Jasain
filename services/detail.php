<?php
session_start();
require_once '../includes/config.php';

// Get service ID from URL
$service_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Fetch service details with provider info and category
$stmt = $pdo->prepare("
    SELECT 
        s.*,
        sc.category_name,
        u.full_name as provider_name,
        u.email as provider_email,
        u.phone_number as provider_phone,
        COALESCE((
            SELECT AVG(r.rating) 
            FROM reviews r 
            JOIN orders o ON r.order_id = o.order_id 
            WHERE o.service_id = s.service_id
        ), 0) as avg_rating,
        COALESCE((
            SELECT COUNT(*) 
            FROM reviews r 
            JOIN orders o ON r.order_id = o.order_id 
            WHERE o.service_id = s.service_id
        ), 0) as review_count
    FROM services s
    LEFT JOIN service_categories sc ON s.category_id = sc.category_id
    LEFT JOIN users u ON s.provider_id = u.user_id
    WHERE s.service_id = ? AND s.status = 'available'
");
$stmt->execute([$service_id]);
$service = $stmt->fetch();

// Fetch reviews for this service
try {
    $stmt = $pdo->prepare("
        SELECT 
            r.*,
            u.full_name as reviewer_name,
            u.user_id as reviewer_id,
            o.order_date,
            o.status as order_status
        FROM orders o
        JOIN reviews r ON o.order_id = r.order_id
        LEFT JOIN users u ON o.customer_id = u.user_id
        WHERE o.service_id = ?
        ORDER BY r.review_date DESC
    ");
    $stmt->execute([$service_id]);
    $reviews = $stmt->fetchAll();
} catch (PDOException $e) {
    $reviews = [];
}

// If service not found, redirect to list page
if (!$service) {
    header('Location: list.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service['service_name']); ?> - Jasain</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ... Copy existing CSS from list.php ... */
        
        /* Additional styles for detail page */
        .service-detail {
            max-width: 1200px;
            margin: 8rem auto 4rem;
            padding: 0 2rem;
        }

        .service-header {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .service-image-main {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .service-info {
            padding: 2rem;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .provider-info {
            margin-top: 2rem;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 0.8rem;
        }

        .reviews-section {
            margin-top: 4rem;
        }

        .review-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.8rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .booking-section {
            position: sticky;
            top: 2rem;
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .price-tag {
            font-size: 2rem;
            color: #2563eb;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .book-now-btn {
            width: 100%;
            padding: 1rem;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .book-now-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .service-header {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="service-detail">
        <div class="service-header">
            <div class="service-images">
                <img src="<?php echo !empty($service['image_url']) ? htmlspecialchars($service['image_url']) : '../assets/images/placeholder-service.jpg'; ?>" 
                     alt="<?php echo htmlspecialchars($service['service_name']); ?>" 
                     class="service-image-main">
            </div>

            <div class="service-info">
                <span class="category-badge"><?php echo htmlspecialchars($service['category_name']); ?></span>
                <h1 class="text-3xl font-bold mb-4"><?php echo htmlspecialchars($service['service_name']); ?></h1>
                
                <div class="flex items-center gap-4 mb-6">
                    <div class="service-rating">
                        <i class="fas fa-star text-yellow-400"></i>
                        <span><?php echo number_format($service['avg_rating'], 1); ?></span>
                        <span class="text-gray-500">(<?php echo $service['review_count']; ?> ulasan)</span>
                    </div>
                </div>

                <div class="description mb-6">
                    <h2 class="text-xl font-semibold mb-2">Deskripsi Layanan</h2>
                    <p class="text-gray-600"><?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
                </div>

                <div class="provider-info">
                    <h2 class="text-xl font-semibold mb-4">Informasi Penyedia Jasa</h2>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white text-xl font-bold">
                            <?php echo strtoupper(substr($service['provider_name'], 0, 1)); ?>
                        </div>
                        <div>
                            <h3 class="font-semibold"><?php echo htmlspecialchars($service['provider_name']); ?></h3>
                            <p class="text-gray-500">Penyedia Jasa</p>
                        </div>
                    </div>
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope mr-2"></i> <?php echo htmlspecialchars($service['provider_email']); ?></p>
                        <p><i class="fas fa-phone mr-2"></i> <?php echo htmlspecialchars($service['provider_phone']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-8">
            <div class="col-span-2">
                <div class="reviews-section">
                    <h2 class="text-2xl font-semibold mb-6">Ulasan (<?php echo $service['review_count']; ?>)</h2>
                    <?php if(empty($reviews)): ?>
                        <p class="text-gray-500">Belum ada ulasan untuk layanan ini.</p>
                    <?php else: ?>
                        <?php foreach($reviews as $review): ?>
                            <div class="review-card">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white">
                                            <?php echo strtoupper(substr($review['reviewer_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold"><?php echo htmlspecialchars($review['reviewer_name']); ?></h4>
                                            <p class="text-sm text-gray-500"><?php echo date('d M Y', strtotime($review['review_date'])); ?></p>
                                        </div>
                                    </div>
                                    <div class="service-rating">
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <span><?php echo $review['rating']; ?></span>
                                    </div>
                                </div>
                                <p class="text-gray-600"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-span-1">
                <div class="booking-section">
                    <div class="price-tag">
                        Rp <?php echo number_format($service['price'], 0, ',', '.'); ?>
                    </div>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="../booking/create.php?service_id=<?php echo $service['service_id']; ?>" class="book-now-btn">
                            Pesan Sekarang
                        </a>
                    <?php else: ?>
                        <a href="../user/login.php?redirect=services/detail.php?id=<?php echo $service['service_id']; ?>" class="book-now-btn">
                            Login untuk Memesan
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>
</body>
</html>