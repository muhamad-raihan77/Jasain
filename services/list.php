<?php
session_start();
require_once '../includes/config.php';

// Fetch all categories
$stmt = $pdo->query("SELECT * FROM service_categories");
$categories = $stmt->fetchAll();

// Prepare the base query with all necessary joins and calculations
$baseQuery = "
    SELECT 
        s.*,
        sc.category_name,
        u.full_name as provider_name,
        u.user_id as provider_id,
        COALESCE((
            SELECT AVG(r.rating)
            FROM orders o
            JOIN reviews r ON o.order_id = r.order_id
            WHERE o.service_id = s.service_id
        ), 0) as avg_rating
    FROM services s
    LEFT JOIN service_categories sc ON s.category_id = sc.category_id
    LEFT JOIN users u ON s.provider_id = u.user_id
    WHERE s.status = 'available'
    AND u.status = 1
";

// Handle category filter
if (isset($_GET['category']) && $_GET['category'] != 'all') {
    $baseQuery .= " AND s.category_id = ?";
    $params[] = $_GET['category'];
}

// Modified ORDER BY clause to handle case when is_featured doesn't exist yet
$baseQuery .= " ORDER BY s.created_at DESC";

// Execute the query
$stmt = $pdo->prepare($baseQuery);
$stmt->execute($params ?? []);
$services = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - Jasain</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f8fafc;
        }

        /* Header styles (same as index.php) */
        header {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            padding: 1.2rem 5%;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo h1 {
            color: #2563eb;
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -1px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2.5rem;
        }

        nav ul li a {
            text-decoration: none;
            color: #1f2937;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        nav ul li a:hover {
            color: #2563eb;
            background-color: #f0f7ff;
        }

        /* Services Page Specific Styles */
        .services-header {
            padding: 8rem 5% 4rem;
            text-align: center;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
        }

        .services-header h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .services-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .services-container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .service-item {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .service-item:hover {
            transform: translateY(-5px);
        }

        .service-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .service-content {
            padding: 1.5rem;
        }

        .service-content h3 {
            color: #1f2937;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .service-content p {
            color: #64748b;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .service-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
        }

        .service-price {
            color: #2563eb;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .service-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .service-rating i {
            color: #fbbf24;
        }

        .book-button {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .book-button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .filters {
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-button {
            padding: 0.5rem 1rem;
            border: 1px solid #2563eb;
            border-radius: 20px;
            background: transparent;
            color: #2563eb;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-button:hover,
        .filter-button.active {
            background: #2563eb;
            color: white;
        }

        @media (max-width: 768px) {
            .services-grid {
                grid-template-columns: 1fr;
            }

            .services-header h2 {
                font-size: 2rem;
            }

            .filters {
                justify-content: center;
            }
        }

        /* Enhanced Footer Styles */
        footer {
            background: linear-gradient(to right, #1f2937, #111827);
            color: white;
            padding: 4rem 2rem 2rem;
            margin-top: 4rem;
            position: relative;
            overflow: hidden;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            text-align: left;
            position: relative;
            z-index: 1;
        }

        .footer-section {
            padding: 0 1rem;
            transition: all 0.3s ease;
        }

        .footer-section:hover {
            transform: translateY(-5px);
        }

        .footer-section h3 {
            color: #fff;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background: #2563eb;
            transition: width 0.3s ease;
        }

        .footer-section:hover h3::after {
            width: 75px;
        }

        .footer-section p {
            color: #cbd5e1;
            line-height: 1.6;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
            transition: all 0.3s ease;
        }

        .footer-links a {
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            position: relative;
            padding-left: 0;
        }

        .footer-links a:hover {
            color: #2563eb;
            padding-left: 5px;
        }

        .footer-links a::before {
            content: '→';
            position: absolute;
            left: -20px;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .footer-links a:hover::before {
            opacity: 1;
            left: -15px;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            color: #fff;
            background: rgba(255,255,255,0.1);
            padding: 0.5rem;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .social-links a:hover {
            background: #2563eb;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(37,99,235,0.3);
        }

        .social-links a::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.1);
            transform: scale(0);
            transition: transform 0.3s ease;
            border-radius: 50%;
        }

        .social-links a:hover::before {
            transform: scale(1);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            position: relative;
        }

        .footer-bottom p {
            color: #cbd5e1;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2rem;
            }

            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }

            .social-links {
                justify-content: center;
            }

            .footer-links a:hover {
                padding-left: 0;
            }

            .footer-links a::before {
                display: none;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <h1>Jasain</h1>
            </div>
            <ul>
                <li><a href="../index.php">Beranda</a></li>
                <li><a href="list.php">Layanan</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="../user/dashboard.php">Dashboard</a></li>
                    <li><a href="../user/logout.php">Keluar</a></li>
                <?php else: ?>
                    <li><a href="../user/login.php">Masuk</a></li>
                    <li><a href="../user/register.php">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="services-header">
            <h2>Layanan Kami</h2>
            <p>Temukan berbagai layanan profesional yang sesuai dengan kebutuhan Anda</p>
        </section>

        <div class="services-container">
            <div class="filters">
                <button class="filter-button active" data-category="all">Semua</button>
                <?php foreach ($categories as $category): ?>
                    <button class="filter-button" data-category="<?php echo $category['category_id']; ?>">
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="services-grid">
                <?php if (empty($services)): ?>
                    <div class="no-services">
                        <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600">Tidak ada layanan tersedia</h3>
                        <p class="text-gray-500">Silakan coba kategori lain atau cek kembali nanti.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($services as $service): ?>
                        <div class="service-item" data-category="<?php echo $service['category_id']; ?>">
                            <?php if ($service['is_featured']): ?>
                                <div class="featured-badge">
                                    <i class="fas fa-star"></i> Featured
                                </div>
                            <?php endif; ?>
                            
                            <img src="<?php echo !empty($service['image_url']) ? htmlspecialchars($service['image_url']) : '../assets/images/placeholder-service.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($service['service_name']); ?>" 
                                 class="service-image">
                            
                            <div class="service-content">
                                <h3><?php echo htmlspecialchars($service['service_name']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?></p>
                                
                                <div class="service-provider">
                                    <i class="fas fa-user-circle"></i>
                                    <span><?php echo htmlspecialchars($service['provider_name']); ?></span>
                                </div>
                                
                                <div class="service-meta">
                                    <span class="service-price">Mulai Rp <?php echo number_format($service['price'], 0, ',', '.'); ?></span>
                                    <div class="service-rating">
                                        <i class="fas fa-star"></i>
                                        <span><?php echo number_format($service['avg_rating'] ?? 0, 1); ?></span>
                                    </div>
                                </div>
                                
                                <a href="detail.php?id=<?php echo $service['service_id']; ?>" class="book-button">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Tentang Jasain</h3>
                <p>Platform penyedia jasa layanan terpercaya yang menghubungkan profesional dengan klien untuk berbagai kebutuhan.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Layanan Kami</h3>
                <ul class="footer-links">
                    <li><a href="#">Jasa Antar-Jemput</a></li>
                    <li><a href="#">Jasa Service</a></li>
                    <li><a href="#">Konsultasi Bisnis</a></li>
                    <li><a href="#">Layanan Lainnya</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Tautan Penting</h3>
                <ul class="footer-links">
                    <li><a href="../about.php">Tentang Kami</a></li>
                    <li><a href="../how-it-works.php">Cara Kerja</a></li>
                    <li><a href="../terms.php">Syarat & Ketentuan</a></li>
                    <li><a href="../privacy.php">Kebijakan Privasi</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Kontak</h3>
                <p>Email: info@jasain.com</p>
                <p>Phone: (021) 1234-5678</p>
                <p>Alamat: Jl. Contoh No. 123, Jakarta</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Jasain. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const filterButtons = document.querySelectorAll('.filter-button');
        const serviceItems = document.querySelectorAll('.service-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                button.classList.add('active');
                
                const categoryId = button.getAttribute('data-category');
                
                serviceItems.forEach(item => {
                    const itemCategoryId = item.getAttribute('data-category');
                    if (categoryId === 'all') {
                        item.style.display = 'block';
                    } else {
                        item.style.display = itemCategoryId === categoryId ? 'block' : 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>
