<?php
session_start();
require_once 'includes/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jasain - Penyedia Jasa Layanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Existing reset styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f8fafc;
        }

        /* Enhanced Header styles */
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

        /* Modern Hero section */
        .hero {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            background-size: 400% 400%;
            color: white;
            padding: 10rem 5% 6rem;
            text-align: center;
            min-height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            animation: gradientBG 15s ease infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to top, #f8fafc, transparent);
        }

        .hero h2 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        /* Enhanced Service Cards */
        .service-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            text-align: center;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(37,99,235,0.1);
            border-color: rgba(37,99,235,0.2);
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .service-image {
            width: 220px;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .service-card:hover .service-image {
            transform: scale(1.05);
        }

        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        .service-card p {
            color: #64748b;
            line-height: 1.6;
        }

        /* Enhanced CTA Button */
        .cta-button {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            margin-top: 2rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(37,99,235,0.3);
            transition: all 0.3s ease;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37,99,235,0.4);
            background: #1d4ed8;
        }

        /* Modern Section Titles */
        .section-title {
            text-align: center;
            margin: 3rem 0;
            color: #1f2937;
            font-size: 2.5rem;
            font-weight: 700;
            position: relative;
            padding-bottom: 1rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: #2563eb;
            border-radius: 2px;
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
                <li><a href="index.php">Beranda</a></li>
                <li><a href="services/list.php">Layanan</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="user/dashboard.php">Dashboard</a></li>
                    <li><a href="user/logout.php">Keluar</a></li>
                <?php else: ?>
                    <li><a href="user/login.php">Masuk</a></li>
                    <li><a href="user/register.php">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <style>
            /* Add these animation styles */
            .service-card {
                animation: fadeInUp 0.6s ease-out;
                transition: all 0.4s ease;
            }

            .service-card:hover {
                transform: translateY(-10px) scale(1.02);
                box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .service-image {
                transition: all 0.5s ease;
            }

            .service-card:hover .service-image {
                transform: scale(1.1) rotate(2deg);
            }

            .service-card h3 {
                position: relative;
                padding-bottom: 10px;
            }

            .service-card h3::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 50%;
                transform: translateX(-50%);
                width: 50px;
                height: 3px;
                background: #2563eb;
                transition: width 0.3s ease;
            }

            .service-card:hover h3::after {
                width: 100px;
            }
        </style>

        <!-- Replace the hero section content -->
                <section class="hero">
                    <h2>Temukan Jasa Layanan Terbaik</h2>
                    <p>Berbagai layanan profesional untuk memenuhi kebutuhan Anda</p>
                    <a href="services/list.php" class="cta-button">Jelajahi Layanan</a>
                </section>
        
        <!-- Replace the featured-services section content -->
                <section class="featured-services">
                    <h2 class="section-title">Layanan Unggulan</h2>
                    <div class="service-grid">
                        <div class="service-card">
                            <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d" alt="Jasa Antar-Jemput" class="service-image">
                            <h3>Jasa Antar-Jemput</h3>
                            <p>Layanan antar jemput yang aman dan terpercaya untuk berbagai keperluan Anda.</p>
                        </div>
                        <div class="service-card">
                            <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952" alt="Jasa Service" class="service-image">
                            <h3>Jasa Service</h3>
                            <p>Perbaikan dan perawatan oleh teknisi profesional berpengalaman.</p>
                        </div>
                        <div class="service-card">
                            <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85" alt="Konsultasi Bisnis" class="service-image">
                            <h3>Konsultasi Bisnis</h3>
                            <p>Konsultasi profesional untuk mengembangkan bisnis Anda.</p>
                        </div>
                    </div>
                </section>
        
        <!-- Add this before closing </main> tag -->
                <section class="featured-services" style="background: #f8fafc;">
                    <h2 class="section-title">Mengapa Memilih Kami?</h2>
                    <div class="service-grid">
                        <div class="service-card">
                            <img src="https://images.unsplash.com/photo-1434626881859-194d67b2b86f" alt="Profesional" class="service-image">
                            <h3>Profesional</h3>
                            <p>Tim profesional yang terlatih dan berpengalaman.</p>
                        </div>
                        <div class="service-card">
                            <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40" alt="Terpercaya" class="service-image">
                            <h3>Terpercaya</h3>
                            <p>Layanan terpercaya dengan review positif dari pelanggan.</p>
                        </div>
                        <div class="service-card">
                            <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216" alt="Harga Terjangkau" class="service-image">
                            <h3>Harga Terjangkau</h3>
                            <p>Harga kompetitif untuk berbagai layanan berkualitas.</p>
                        </div>
                    </div>
                </section>

                <section class="featured-services">
        <h2 class="section-title">Layanan Populer</h2>
        <div class="service-grid">
            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1590650153855-d9e808231d41" alt="Jasa Design" class="service-image">
                <h3>Jasa Design</h3>
                <p>Layanan design profesional untuk kebutuhan brand dan marketing Anda.</p>
            </div>
            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4" alt="Jasa Kebersihan" class="service-image">
                <h3>Jasa Kebersihan</h3>
                <p>Layanan pembersihan profesional untuk rumah dan kantor.</p>
            </div>
            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3" alt="Jasa IT" class="service-image">
                <h3>Jasa IT</h3>
                <p>Solusi teknologi informasi untuk mengembangkan bisnis digital Anda.</p>
            </div>
        </div>
    </section>

    <section style="background: #fff; padding: 4rem 0;">
        <h2 class="section-title">Testimoni Pelanggan</h2>
        <div class="service-grid">
            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80" alt="Testimoni 1" class="service-image" style="width: 120px; height: 120px; border-radius: 50%;">
                <h3>Sarah Johnson</h3>
                <p>"Sangat puas dengan layanan yang diberikan. Profesional dan tepat waktu."</p>
            </div>
            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e" alt="Testimoni 2" class="service-image" style="width: 120px; height: 120px; border-radius: 50%;">
                <h3>Michael Chen</h3>
                <p>"Kualitas kerja yang luar biasa dan harga yang sangat terjangkau."</p>
            </div>
            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330" alt="Testimoni 3" class="service-image" style="width: 120px; height: 120px; border-radius: 50%;">
                <h3>Amanda Williams</h3>
                <p>"Platform yang sangat membantu untuk menemukan jasa profesional."</p>
            </div>
        </div>
    </section>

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
                    <li><a href="services/list.php">Jasa Antar-Jemput</a></li>
                    <li><a href="services/list.php">Jasa Service</a></li>
                    <li><a href="services/list.php">Konsultasi Bisnis</a></li>
                    <li><a href="services/list.php">Layanan Lainnya</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Tautan Penting</h3>
                <ul class="footer-links">
                    <li><a href="about.php">Tentang Kami</a></li>
                    <li><a href="how-it-works.php">Cara Kerja</a></li>
                    <li><a href="terms.php">Syarat & Ketentuan</a></li>
                    <li><a href="privacy.php">Kebijakan Privasi</a></li>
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

    <script src="assets/js/main.js"></script>
</body>
</html>

    <!-- ... existing closing main tag ... -->