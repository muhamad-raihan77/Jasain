<?php
session_start();
require_once 'includes/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - Jasain</title>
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

        /* Header styles */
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

        /* Enhanced Header Animation */
        .logo h1 {
            color: #2563eb;
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -1px;
            position: relative;
            overflow: hidden;
        }

        .logo h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            transform: translateX(-100%);
            animation: logoUnderline 3s infinite;
        }

        @keyframes logoUnderline {
            50% { transform: translateX(100%); }
        }

        nav ul li a {
            text-decoration: none;
            color: #1f2937;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }

        nav ul li a::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #2563eb;
            opacity: 0;
            transform: scale(0.5);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: -1;
            border-radius: 8px;
        }

        nav ul li a:hover {
            color: white;
        }

        nav ul li a:hover::before {
            opacity: 1;
            transform: scale(1);
        }

        /* Enhanced Privacy Sections */
        .privacy-section {
            margin-bottom: 3.5rem;
            padding: 2rem;
            background: rgba(248, 250, 252, 0.8);
            border-radius: 16px;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(226, 232, 240, 0.6);
            backdrop-filter: blur(10px);
        }

        .privacy-section:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            background: rgba(255, 255, 255, 0.95);
        }

        .privacy-section h3 {
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.6s forwards;
        }

        .privacy-section p, .privacy-section ul {
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.6s 0.2s forwards;
        }

        @keyframes fadeInUp {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Enhanced Footer */
        .footer-section {
            transition: transform 0.3s ease;
        }

        .footer-section:hover {
            transform: translateY(-5px);
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #2563eb;
            transform: rotate(360deg);
        }

        .footer-links a {
            position: relative;
        }

        .footer-links a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: #2563eb;
            transition: width 0.3s ease;
        }

        .footer-links a:hover::after {
            width: 100%;
        }

        /* Smooth Scroll Behavior */
        html {
            scroll-behavior: smooth;
        }

        /* Loading Animation */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .privacy-container::before {
            background: linear-gradient(90deg, #2563eb, #3b82f6, #2563eb);
            background-size: 200% 200%;
            animation: gradientBG 3s ease infinite;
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

        /* Privacy Content Styles */
        .privacy-container {
            max-width: 1000px;
            margin: 120px auto 60px;
            padding: 3rem;
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
        }

        .privacy-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
        }

        .privacy-header {
            text-align: center;
            margin-bottom: 4rem;
            position: relative;
        }

        .privacy-header h2 {
            color: #1f2937;
            font-size: 2.8rem;
            margin-bottom: 1.2rem;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .privacy-header p {
            color: #64748b;
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .privacy-section {
            margin-bottom: 3.5rem;
            padding: 2rem;
            background: #f8fafc;
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .privacy-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .privacy-section h3 {
            color: #1f2937;
            font-size: 1.6rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
            position: relative;
            display: flex;
            align-items: center;
        }

        .privacy-section h3::before {
            content: '';
            width: 8px;
            height: 8px;
            background: #2563eb;
            border-radius: 50%;
            margin-right: 12px;
        }

        .privacy-section p {
            color: #64748b;
            line-height: 1.9;
            margin-bottom: 1.2rem;
            font-size: 1.05rem;
        }

        .privacy-section ul {
            list-style-type: none;
            margin-left: 0;
            margin-bottom: 1.2rem;
        }

        .privacy-section ul li {
            color: #64748b;
            line-height: 1.9;
            margin-bottom: 1rem;
            padding-left: 1.5rem;
            position: relative;
            font-size: 1.05rem;
        }

        .privacy-section ul li::before {
            content: '•';
            color: #2563eb;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        /* Footer styles from index.php */
        footer {
            background: linear-gradient(to right, #1f2937, #111827);
            color: white;
            padding: 4rem 2rem 2rem;
            margin-top: 4rem;
            position: relative;
            overflow: hidden;
        }

        /* ... (include all footer styles from index.php) ... */

        @media (max-width: 768px) {
            .privacy-container {
                padding: 2rem;
                margin: 100px 1rem 40px;
            }

            .privacy-header h2 {
                font-size: 2.2rem;
            }

            .privacy-header p {
                font-size: 1.1rem;
            }

            .privacy-section {
                padding: 1.5rem;
            }

            .privacy-section h3 {
                font-size: 1.4rem;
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
        <div class="privacy-container">
            <div class="privacy-header">
                <h2>Kebijakan Privasi</h2>
                <p>Kami berkomitmen untuk melindungi privasi dan data pribadi pengguna Jasain</p>
            </div>

            <div class="privacy-section">
                <h3>1. Informasi yang Kami Kumpulkan</h3>
                <ul>
                    <li>Data pribadi seperti nama, alamat email, dan nomor telepon</li>
                    <li>Informasi profil dan preferensi layanan</li>
                    <li>Data transaksi dan riwayat penggunaan layanan</li>
                    <li>Informasi perangkat dan penggunaan website</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h3>2. Penggunaan Informasi</h3>
                <ul>
                    <li>Menyediakan dan meningkatkan layanan kami</li>
                    <li>Memproses transaksi dan pembayaran</li>
                    <li>Mengirim pembaruan dan informasi layanan</li>
                    <li>Menganalisis dan meningkatkan pengalaman pengguna</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h3>3. Keamanan Data</h3>
                <p>Kami menerapkan langkah-langkah keamanan yang ketat untuk melindungi data pengguna dari akses tidak sah, perubahan, atau pengungkapan.</p>
            </div>

            <div class="privacy-section">
                <h3>4. Berbagi Informasi</h3>
                <ul>
                    <li>Dengan penyedia layanan yang terdaftar di platform</li>
                    <li>Untuk keperluan hukum dan regulasi</li>
                    <li>Dengan persetujuan pengguna</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h3>5. Hak Pengguna</h3>
                <ul>
                    <li>Mengakses dan memperbarui informasi pribadi</li>
                    <li>Meminta penghapusan data</li>
                    <li>Menolak penggunaan data untuk tujuan tertentu</li>
                    <li>Mengunduh data pribadi dalam format yang dapat dibaca</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h3>6. Perubahan Kebijakan</h3>
                <p>Kami dapat memperbarui kebijakan privasi ini dari waktu ke waktu. Perubahan signifikan akan diberitahukan kepada pengguna melalui email atau pemberitahuan di platform.</p>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Tentang Jasain</h3>
                <p>Platform penyedia jasa layanan terpercaya yang menghubungkan profesional dengan klien untuk berbagai kebutuhan.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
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
    </footer>

    <style>
        footer {
            background-color: #1e293b;
            padding: 2rem;
            color: #fff;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section h3 {
            color: #fff;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .footer-section p {
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #fff;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: #fff;
        }

        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .social-links {
                justify-content: center;
            }
        }
    </style>
        <div class="footer-bottom">
            <p>&copy; 2024 Jasain. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>