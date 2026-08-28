<?php
session_start();
require_once 'includes/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>x Kerja - Jasain</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .how-it-works-hero {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            background-size: 200% 200%;
            color: white;
            padding: 8rem 5% 4rem;
            text-align: center;
            animation: gradient 15s ease infinite;
        }

        .how-it-works-hero h1 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            color: white;
        }

        .how-it-works-hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .steps-container {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        
            /* Header styles */
            header {
                background-color: #fff;
                padding: 1rem 2rem;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                position: fixed;
                width: 100%;
                top: 0;
                z-index: 1000;
            }
        
            nav {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
        
            .logo {
                text-decoration: none;
            }
        
            .logo h1 {
                color: #2563eb;
                font-size: 1.5rem;
                font-weight: 600;
            }
        
            nav ul {
                display: flex;
                gap: 2rem;
                list-style: none;
                margin: 0;
                padding: 0;
            }
        
            nav ul li a {
                color: #1f2937;
                text-decoration: none;
                font-size: 0.95rem;
                font-weight: 500;
                transition: color 0.3s ease;
            }
        
            nav ul li a:hover {
                color: #2563eb;
            }
        


        .step-card {
            display: flex;
            align-items: flex-start;
            gap: 2rem;
            margin-bottom: 3rem;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            position: relative;
        }

        .step-card:hover {
            transform: translateY(-5px);
        }

        .step-number {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 600;
            flex-shrink: 0;
        }

        .step-content {
            flex: 1;
        }

        .step-content h3 {
            color: #1f2937;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .step-content p {
            color: #64748b;
            line-height: 1.6;
        }

        .step-icon {
            font-size: 2.5rem;
            color: #2563eb;
            margin-bottom: 1rem;
        }

        .benefits-section {
            background: #f8fafc;
            padding: 4rem 0;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .benefit-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }

        .benefit-card:hover {
            transform: translateY(-5px);
        }

        .benefit-card i {
            font-size: 2.5rem;
            color: #2563eb;
            margin-bottom: 1rem;
        }

        .benefit-card h3 {
            color: #1f2937;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .benefit-card p {
            color: #64748b;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .step-card {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 1.5rem;
            }

            .how-it-works-hero h1 {
                font-size: 2.5rem;
            }

            .step-content h3 {
                font-size: 1.3rem;
            }
        }

        
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">
                <h1>Jasain</h1>
            </a>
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
        <section class="how-it-works-hero">
            <h1>Cara Kerja Jasain</h1>
            <p>Temukan kemudahan dalam menggunakan layanan kami dengan langkah-langkah sederhana</p>
        </section>

        <div class="steps-container">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-content">
                    <i class="fas fa-user-plus step-icon"></i>
                    <h3>Daftar Akun</h3>
                    <p>Buat akun Jasain Anda dengan mudah menggunakan email atau nomor telepon. Lengkapi profil Anda untuk memulai.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-content">
                    <i class="fas fa-search step-icon"></i>
                    <h3>Pilih Layanan</h3>
                    <p>Telusuri berbagai layanan yang tersedia dan pilih sesuai kebutuhan Anda. Filter berdasarkan kategori, harga, atau rating.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-content">
                    <i class="fas fa-calendar-check step-icon"></i>
                    <h3>Buat Pesanan</h3>
                    <p>Pilih jadwal dan detail layanan yang Anda inginkan. Diskusikan kebutuhan spesifik dengan penyedia jasa.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">4</div>
                <div class="step-content">
                    <i class="fas fa-credit-card step-icon"></i>
                    <h3>Pembayaran Aman</h3>
                    <p>Lakukan pembayaran melalui sistem pembayaran kami yang aman. Dana akan ditahan hingga layanan selesai.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">5</div>
                <div class="step-content">
                    <i class="fas fa-star step-icon"></i>
                    <h3>Berikan Review</h3>
                    <p>Setelah layanan selesai, berikan rating dan review untuk membantu pengguna lain.</p>
                </div>
            </div>
        </div>

        <section class="benefits-section">
            <h2 class="section-title">Keunggulan Menggunakan Jasain</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Aman & Terpercaya</h3>
                    <p>Semua penyedia jasa telah terverifikasi dan dijamin keamanannya.</p>
                </div>

                <div class="benefit-card">
                    <i class="fas fa-hand-holding-usd"></i>
                    <h3>Harga Transparan</h3>
                    <p>Harga yang jelas dan tidak ada biaya tersembunyi.</p>
                </div>

                <div class="benefit-card">
                    <i class="fas fa-headset"></i>
                    <h3>Dukungan 24/7</h3>
                    <p>Tim support kami siap membantu Anda kapan saja.</p>
                </div>

                <div class="benefit-card">
                    <i class="fas fa-percent"></i>
                    <h3>Promo Menarik</h3>
                    <p>Dapatkan berbagai penawaran khusus dan diskon menarik.</p>
                </div>
            </div>
        </section>
    </main>

    <style>
        /* Add these footer styles */
        footer {
            background-color: #1f2937;
            color: #fff;
            padding: 4rem 2rem 2rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        .footer-section h3 {
            color: #fff;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 40px;
            height: 2px;
            background-color: #2563eb;
        }

        .footer-section p {
            color: #cbd5e1;
            line-height: 1.6;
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
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #2563eb;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            color: #fff;
            background: rgba(255,255,255,0.1);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #2563eb;
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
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

    <!-- Replace the existing footer with this -->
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
