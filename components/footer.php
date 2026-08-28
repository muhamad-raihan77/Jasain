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
                <li><a href="<?php echo function_exists('base_url') ? base_url('services/list.php') : '/Jasain/services/list.php'; ?>">Semua Layanan</a></li>
                <li><a href="<?php echo function_exists('base_url') ? base_url('services/list.php?category=1') : '/Jasain/services/list.php?category=1'; ?>">Jasa Service</a></li>
                <li><a href="<?php echo function_exists('base_url') ? base_url('services/list.php?category=2') : '/Jasain/services/list.php?category=2'; ?>">Konsultasi</a></li>
                <li><a href="<?php echo function_exists('base_url') ? base_url('services/list.php?category=3') : '/Jasain/services/list.php?category=3'; ?>">Jasa Lainnya</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>Tautan Penting</h3>
            <ul class="footer-links">
                <li><a href="<?php echo function_exists('base_url') ? base_url('about.php') : '/Jasain/about.php'; ?>">Tentang Kami</a></li>
                <li><a href="<?php echo function_exists('base_url') ? base_url('how-it-works.php') : '/Jasain/how-it-works.php'; ?>">Cara Kerja</a></li>
                <li><a href="<?php echo function_exists('base_url') ? base_url('terms.php') : '/Jasain/terms.php'; ?>">Syarat & Ketentuan</a></li>
                <li><a href="<?php echo function_exists('base_url') ? base_url('privacy.php') : '/Jasain/privacy.php'; ?>">Kebijakan Privasi</a></li>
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
        <p>&copy; <?php echo date('Y'); ?> Jasain. All rights reserved.</p>
    </div>
</footer>

<style>
    footer {
        background-color: #1f2937;
        color: #f3f4f6;
        padding: 4rem 5% 1rem;
        margin-top: 4rem;
    }

    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 3rem;
    }

    .footer-section h3 {
        color: #fff;
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
    }

    .footer-section p {
        color: #9ca3af;
        line-height: 1.6;
    }

    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .social-links a {
        color: #f3f4f6;
        font-size: 1.2rem;
        transition: color 0.3s ease;
    }

    .social-links a:hover {
        color: #2563eb;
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
        transition: color 0.3s ease;
    }

    .footer-links a:hover {
        color: #2563eb;
    }

    .footer-bottom {
        text-align: center;
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid #374151;
    }

    .footer-bottom p {
        color: #9ca3af;
    }

    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
    }
</style>