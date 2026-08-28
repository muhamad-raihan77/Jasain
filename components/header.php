<header>
    <nav>
        <div class="logo">
            <a href="<?php echo function_exists('base_url') ? base_url('index.php') : '/Jasain/index.php'; ?>">
                <h1>Jasain</h1>
            </a>
        </div>
        <ul>
            <li><a href="<?php echo function_exists('base_url') ? base_url('index.php') : '/Jasain/index.php'; ?>">Beranda</a></li>
            <li><a href="<?php echo function_exists('base_url') ? base_url('services/list.php') : '/Jasain/services/list.php'; ?>">Layanan</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li>
                    <span class="welcome-text">
                        Welcome, <?php echo isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : (isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'); ?>
                    </span>
                </li>
                <li>
                    <?php
                        $dash_link = '/Jasain/customer/dashboard.php';
                        if (function_exists('get_user_dashboard')) {
                            $dash_link = get_user_dashboard();
                        } elseif (isset($_SESSION['role'])) {
                            if ($_SESSION['role'] === 'admin') $dash_link = '/Jasain/admin/dashboard.php';
                            elseif ($_SESSION['role'] === 'provider') $dash_link = '/Jasain/provider/dashboard.php';
                        }
                    ?>
                    <a href="<?php echo $dash_link; ?>">Dashboard</a>
                </li>
                <li><a href="<?php echo function_exists('base_url') ? base_url('user/logout.php') : '/Jasain/user/logout.php'; ?>">Keluar</a></li>
            <?php else: ?>
                <li><a href="<?php echo function_exists('base_url') ? base_url('user/login.php') : '/Jasain/user/login.php'; ?>">Masuk</a></li>
                <li><a href="<?php echo function_exists('base_url') ? base_url('user/register.php') : '/Jasain/user/register.php'; ?>">Daftar</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<style>
    header {
        background-color: #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        padding: 0.5rem 5%;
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

    .logo a {
        text-decoration: none;
    }

    .logo h1 {
        color: #2563eb;
        font-size: 1.5rem;
        font-weight: 600;
        letter-spacing: -0.5px;
    }

    nav ul {
        display: flex;
        list-style: none;
        gap: 2rem;
        margin: 0;
        padding: 0;
        align-items: center;
    }

    nav ul li a {
        text-decoration: none;
        color: #1f2937;
        font-weight: 500;
        transition: all 0.3s ease;
        padding: 0.3rem 0.6rem;
        font-size: 0.9rem;
    }

    nav ul li a:hover {
        color: #2563eb;
    }

    .welcome-text {
        color: #4b5563;
        font-weight: 500;
        padding: 0.3rem 0.6rem;
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        nav {
            flex-direction: column;
            gap: 0.5rem;
        }

        nav ul {
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
        }
    }
</style>