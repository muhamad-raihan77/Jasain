<?php
session_start();
require_once 'includes/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - Jasain</title>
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

        /* Header styles from index.php */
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

        /* Terms Content Styles */
        .terms-container {
            max-width: 1000px;
            margin: 120px auto 60px;
            padding: 3rem;
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
        }

        .terms-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
        }

        .terms-header {
            text-align: center;
            margin-bottom: 4rem;
            position: relative;
        }

        .terms-header h2 {
            color: #1f2937;
            font-size: 2.8rem;
            margin-bottom: 1.2rem;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .terms-header p {
            color: #64748b;
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .terms-section {
            margin-bottom: 3.5rem;
            padding: 2rem;
            background: #f8fafc;
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .terms-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .terms-section h3 {
            color: #1f2937;
            font-size: 1.6rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
            position: relative;
            display: flex;
            align-items: center;
        }

        .terms-section h3::before {
            content: '';
            width: 8px;
            height: 8px;
            background: #2563eb;
            border-radius: 50%;
            margin-right: 12px;
        }

        .terms-section p {
            color: #64748b;
            line-height: 1.9;
            margin-bottom: 1.2rem;
            font-size: 1.05rem;
        }

        .terms-section ul {
            list-style-type: none;
            margin-left: 0;
            margin-bottom: 1.2rem;
        }

        .terms-section ul li {
            color: #64748b;
            line-height: 1.9;
            margin-bottom: 1rem;
            padding-left: 1.5rem;
            position: relative;
            font-size: 1.05rem;
        }

        .terms-section ul li::before {
            content: '•';
            color: #2563eb;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .terms-container {
                padding: 2rem;
                margin: 100px 1rem 40px;
            }

            .terms-header h2 {
                font-size: 2.2rem;
            }

            .terms-header p {
                font-size: 1.1rem;
            }

            .terms-section {
                padding: 1.5rem;
            }

            .terms-section h3 {
                font-size: 1.4rem;
            }
        }

        .terms-section h3 {
            color: #1f2937;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .terms-section p {
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .terms-section ul {
            list-style-type: disc;
            margin-left: 1.5rem;
            margin-bottom: 1rem;
        }

        .terms-section ul li {
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 0.5rem;
        }

        /* Footer styles from index.php */
        /* ... Copy all footer styles from index.php ... */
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
        <div class="terms-container">
            <div class="terms-header">
                <h2>Syarat & Ketentuan</h2>
                <p>Mohon baca dengan seksama syarat dan ketentuan penggunaan layanan Jasain</p>
            </div>

            <div class="terms-section">
                <h3>1. Ketentuan Umum</h3>
                <p>Dengan menggunakan platform Jasain, Anda menyetujui untuk terikat dengan syarat dan ketentuan yang berlaku. Syarat dan ketentuan ini dapat diperbarui sewaktu-waktu tanpa pemberitahuan terlebih dahulu.</p>
            </div>

            <div class="terms-section">
                <h3>2. Pendaftaran dan Akun</h3>
                <ul>
                    <li>Pengguna wajib berusia minimal 17 tahun atau sudah memiliki KTP</li>
                    <li>Informasi yang diberikan saat pendaftaran harus akurat dan valid</li>
                    <li>Pengguna bertanggung jawab atas keamanan akun dan password</li>
                    <li>Jasain berhak menonaktifkan akun yang melanggar ketentuan</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>3. Layanan</h3>
                <ul>
                    <li>Jasain hanya bertindak sebagai platform penghubung</li>
                    <li>Kualitas layanan menjadi tanggung jawab penyedia jasa</li>
                    <li>Harga layanan dapat berubah sesuai kebijakan penyedia jasa</li>
                    <li>Pembatalan layanan mengikuti kebijakan yang berlaku</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>4. Pembayaran</h3>
                <ul>
                    <li>Pembayaran dilakukan melalui metode yang disediakan platform</li>
                    <li>Biaya tambahan mungkin berlaku untuk layanan tertentu</li>
                    <li>Pengembalian dana mengikuti kebijakan yang berlaku</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>5. Hak dan Kewajiban</h3>
                <ul>
                    <li>Pengguna wajib mematuhi hukum yang berlaku</li>
                    <li>Dilarang menggunakan platform untuk tujuan ilegal</li>
                    <li>Jasain berhak menolak atau membatasi akses layanan</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>6. Privasi dan Data</h3>
                <p>Penggunaan data pribadi mengikuti kebijakan privasi yang berlaku. Jasain berkomitmen menjaga keamanan data pengguna sesuai dengan peraturan yang berlaku.</p>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Tentang Jasain</h3>
                <p>Platform penyedia jasa layanan terpercaya yang menghubungkan profesional dengan klien untuk berbagai kebutuhan.</p>
                <div class="social-links">
                    <a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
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

    <style>
        footer {
            background-color: #1e293b;
            color: #fff;
            padding: 4rem 2rem 2rem;
            position: relative;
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
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .footer-section p {
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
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
            margin-top: 1.5rem;
        }

        .social-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: #fff;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #334155;
        }

        .footer-bottom p {
            color: #94a3b8;
            font-size: 0.9rem;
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
</body>
</html>