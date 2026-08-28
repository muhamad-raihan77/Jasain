<?php
session_start();
require_once 'includes/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Jasain</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Update existing styles */
        .about-hero {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            background-size: 200% 200%;
            color: white;
            padding: 10rem 5% 6rem;
            text-align: center;
            position: relative;
            animation: gradient 15s ease infinite;
            overflow: hidden;
        }

        .about-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,128C960,128,1056,192,1152,208C1248,224,1344,192,1392,176L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: center;
            opacity: 0.1;
        }

        .about-hero {
            background: #2563eb;
            color: white;
            padding: 10rem 5% 6rem;
            text-align: center;
            position: relative;
        }

        .about-hero::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .about-hero h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            color: #ffffff;
        }

        .about-hero p {
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.9;
            line-height: 1.8;
            color: #ffffff;
        }

        .about-content {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
            position: relative;
        }

        .about-section {
            margin-bottom: 4rem;
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(37,99,235,0.1);
        }

        .about-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(37,99,235,0.1);
        }

        .about-section h2 {
            color: #1f2937;
            font-size: 2.2rem;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
            font-weight: 700;
        }

        .about-section h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            border-radius: 2px;
        }

        .about-section p {
            color: #4b5563;
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2.5rem;
            margin-top: 2rem;
        }

        .team-member {
            text-align: center;
            padding: 2rem;
            background: #f8fafc;
            border-radius: 16px;
            transition: all 0.3s ease;
            border: 1px solid rgba(37,99,235,0.1);
            position: relative;
            overflow: hidden;
        }

        .team-member::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: linear-gradient(135deg, rgba(37,99,235,0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(37,99,235,0.1);
        }

        .team-member:hover::before {
            opacity: 1;
        }

        .team-member img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            margin-bottom: 1.5rem;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 8px 20px rgba(37,99,235,0.15);
            transition: transform 0.3s ease;
        }

        .team-member:hover img {
            transform: scale(1.05);
        }

        .team-member h3 {
            color: #1f2937;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2.5rem;
            margin-top: 2rem;
        }

        .value-card {
            background: #f8fafc;
            padding: 2.5rem;
            border-radius: 16px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(37,99,235,0.1);
            position: relative;
            overflow: hidden;
        }

        .value-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .value-card:hover::before {
            transform: scaleX(1);
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(37,99,235,0.1);
        }

        .value-card i {
            font-size: 3rem;
            color: #2563eb;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: transform 0.3s ease;
        }

        .value-card:hover i {
            transform: scale(1.1);
        }

        .value-card h3 {
            font-size: 1.5rem;
            color: #1f2937;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        /* Enhanced Header Styles */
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
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo h1 {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -1px;
            transition: transform 0.3s ease;
        }

        .logo:hover h1 {
            transform: translateY(-2px);
        }

        nav ul {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        nav ul li a {
            color: #1f2937;
            font-weight: 500;
            padding: 0.7rem 1.2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
            text-decoration: none;
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        nav ul li a:hover::after {
            transform: scaleX(1);
        }

        nav ul li a:hover {
            color: #2563eb;
            background: rgba(37, 99, 235, 0.05);
        }

        /* Enhanced Footer Styles */
        footer {
            background: #1f2937;
            color: #fff;
            padding: 5rem 5% 2rem;
            position: relative;
            overflow: hidden;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer-section {
            padding: 1rem;
            transition: transform 0.3s ease;
        }

        .footer-section:hover {
            transform: translateY(-5px);
        }

        .footer-section h3 {
            color: #fff;
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.8rem;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .footer-section:hover h3::after {
            width: 60px;
        }

        .footer-section p {
            color: #9ca3af;
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #9ca3af;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }

        .footer-links a::before {
            content: '→';
            margin-right: 0.5rem;
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: #fff;
            transform: translateX(5px);
        }

        .footer-links a:hover::before {
            opacity: 1;
            transform: translateX(0);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            color: #9ca3af;
            font-size: 1.2rem;
            padding: 0.8rem;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 4rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-bottom p {
            color: #9ca3af;
            font-size: 0.9rem;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @media (max-width: 768px) {
            .about-hero h1 {
                font-size: 2.8rem;
            }

            .about-hero p {
                font-size: 1.1rem;
            }

            .about-section {
                padding: 2rem;
            }

            .about-section h2 {
                font-size: 2rem;
            }

            .team-grid,
            .values-grid {
                gap: 1.5rem;
            }

            header {
                padding: 1rem;
            }
            
            nav ul {
                gap: 1rem;
            }
            
            nav ul li a {
                padding: 0.5rem 0.8rem;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .footer-section {
                text-align: center;
            }
            
            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .social-links {
                justify-content: center;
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
        <section class="about-hero">
            <h1>Tentang Kami</h1>
            <p>Jasain adalah platform yang menghubungkan penyedia jasa profesional dengan klien yang membutuhkan layanan berkualitas</p>
        </section>

        <div class="about-content">
            <!-- Vision Section -->
            <section class="about-section" data-aos="fade-up">
                <h2>Visi Kami</h2>
                <p>Menjadi platform terdepan dalam menyediakan layanan jasa profesional yang terpercaya dan berkualitas di Indonesia, serta berkomitmen untuk memberikan solusi terbaik bagi setiap kebutuhan klien kami.</p>
            </section>

            <!-- Mission Section -->
            <section class="about-section" data-aos="fade-up">
                <h2>Misi Kami</h2>
                <div class="values-grid">
                    <div class="value-card" data-aos="zoom-in" data-aos-delay="100">
                        <div class="card-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="card-content">
                            <h3>Memudahkan Koneksi</h3>
                            <p>Membangun jembatan yang efektif antara penyedia jasa profesional dan klien yang membutuhkan.</p>
                        </div>
                    </div>
                    <div class="value-card" data-aos="zoom-in" data-aos-delay="200">
                        <div class="card-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="card-content">
                            <h3>Menjamin Kualitas</h3>
                            <p>Memastikan setiap layanan memenuhi standar kualitas tertinggi melalui sistem verifikasi yang ketat.</p>
                        </div>
                    </div>
                    <div class="value-card" data-aos="zoom-in" data-aos-delay="300">
                        <div class="card-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="card-content">
                            <h3>Mendorong Pertumbuhan</h3>
                            <p>Mendukung pertumbuhan bisnis penyedia jasa dan memberikan solusi terbaik bagi klien.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Achievements Section -->
            <section class="about-section" data-aos="fade-up">
                <h2>Pencapaian Kami</h2>
                <div class="values-grid">
                    <div class="value-card achievement-card" data-aos="zoom-in" data-aos-delay="100">
                        <div class="card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="card-content">
                            <h3 class="counter">1000+</h3>
                            <p>Penyedia jasa profesional telah bergabung dengan platform kami</p>
                        </div>
                    </div>
                    <div class="value-card achievement-card" data-aos="zoom-in" data-aos-delay="200">
                        <div class="card-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="card-content">
                            <h3 class="counter">5000+</h3>
                            <p>Proyek berhasil diselesaikan dengan tingkat kepuasan tinggi</p>
                        </div>
                    </div>
                    <div class="value-card achievement-card" data-aos="zoom-in" data-aos-delay="300">
                        <div class="card-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="card-content">
                            <h3 class="counter">4.8/5</h3>
                            <p>Rating rata-rata dari pengguna platform kami</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Advantages Section -->
            <section class="about-section" data-aos="fade-up">
                <h2>Keunggulan Kami</h2>
                <div class="values-grid">
                    <div class="value-card advantage-card" data-aos="zoom-in" data-aos-delay="100">
                        <div class="card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="card-content">
                            <h3>Layanan 24/7</h3>
                            <p>Tim support kami siap membantu Anda kapanpun dibutuhkan.</p>
                        </div>
                    </div>
                    <div class="value-card advantage-card" data-aos="zoom-in" data-aos-delay="200">
                        <div class="card-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div class="card-content">
                            <h3>Pembayaran Aman</h3>
                            <p>Sistem pembayaran yang aman dan transparan untuk semua transaksi.</p>
                        </div>
                    </div>
                    <div class="value-card advantage-card" data-aos="zoom-in" data-aos-delay="300">
                        <div class="card-icon">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div class="card-content">
                            <h3>Profesional Terverifikasi</h3>
                            <p>Semua penyedia jasa melalui proses verifikasi yang ketat.</p>
                        </div>
                    </div>
                </div>
            </section>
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

<style>
        /* Enhanced Hero Section */
        .about-hero {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            animation: gradientBG 15s ease infinite;
            position: relative;
        }

        .about-hero::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .about-hero h1 {
            animation: slideUp 1s ease forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .about-hero p {
            animation: slideUp 1s ease 0.3s forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        /* Enhanced Section Cards */
        .about-section {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(37,99,235,0.1);
            transform-origin: center;
            animation: scaleIn 0.5s ease forwards;
        }

        /* Enhanced Team Member Cards */
        .team-member {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .team-member img {
            transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .team-member:hover img {
            transform: scale(1.1) rotate(5deg);
        }

        /* Enhanced Value Cards */
        .value-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .value-card:hover {
            transform: translateY(-10px) scale(1.02);
        }

        .value-card i {
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .value-card:hover i {
            transform: scale(1.2) rotate(360deg);
        }

        /* New Animations */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Scroll Animation */
        .about-section {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .about-section.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Enhanced Footer Animation */
        .footer-section {
            animation: fadeIn 0.5s ease forwards;
            opacity: 0;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .value-card::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: radial-gradient(circle at center, rgba(37,99,235,0.1) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .value-card:hover::after {
        opacity: 1;
    }

    @keyframes gradientAnimation {
        0% { background-position: 0% 50% }
        50% { background-position: 100% 50% }
        100% { background-position: 0% 50% }
    }

    @keyframes backgroundMove {
        from { transform: translateX(0) translateY(0); }
        to { transform: translateX(-20px) translateY(-20px); }
    }

    @keyframes floatAnimation {
        0% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0); }
    }

    </style>


    <script>
        // Intersection Observer for scroll animations
        const sections = document.querySelectorAll('.about-section');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.2
        });

        sections.forEach(section => {
            observer.observe(section);
        });
    </script>