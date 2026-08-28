<?php
require_once '../includes/config.php';

// Redirect jika sudah login
if (is_logged_in()) {
    // Redirect berdasarkan role yang sudah login
    switch($_SESSION['role']) {
        case 'admin':            // Ubah dari 'administrator' ke 'admin'
            header("Location: ../admin/dashboard.php");
            break;
        case 'provider':
            header("Location: ../provider/dashboard.php");
            break;
        case 'customer':
            header("Location: ../customer/dashboard.php");
            break;
        default:
            header("Location: ../index.php");
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = isset($_POST['username_or_email']) ? trim($_POST['username_or_email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $selected_role = isset($_POST['role']) ? trim($_POST['role']) : '';

    if (empty($username_or_email) || empty($password) || empty($selected_role)) {
        $error = "Please fill in all fields.";
    } else {
        // Query untuk memeriksa username/email dan role
        $stmt = $pdo->prepare("SELECT user_id, username, email, password, role, full_name 
                              FROM users 
                              WHERE (username = :username OR email = :email) 
                              AND role = :role 
                              LIMIT 1");
        $stmt->execute([
            'username' => $username_or_email,
            'email' => $username_or_email,
            'role' => $selected_role
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            // Redirect berdasarkan role
            switch($user['role']) {
                case 'admin':
                    header("Location: ../admin/dashboard.php");
                    break;
                case 'provider':
                    header("Location: ../provider/dashboard.php");
                    break;
                case 'customer':
                    header("Location: ../customer/dashboard.php");
                    break;
                default:
                    header("Location: ../index.php");
            }
            exit;
        } else {
            $error = "Invalid credentials or role mismatch.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jasain</title>
    <!-- CSS dari root -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            padding: 40px 45px;
            animation: fadeIn 0.6s ease-out, slideUp 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(30px); }
            to { transform: translateY(0); }
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;    
            font-size: 1rem;
            transition: all 0.3s ease;
            animation: fadeIn 0.5s ease-out;
        }

        button {
            width: 100%;
            background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
            color: #fff;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }

        .error {
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .form-group {
            margin-bottom: 20px;
            animation: fadeInUp 0.5s ease-out;
            animation-fill-mode: both;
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

        .login-card h1 {
            text-align: center;
            color: #2c3e50;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .login-card p.subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2c3e50;
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            border-color: #43cea2;
            box-shadow: 0 0 0 4px rgba(67, 206, 162, 0.1);
            outline: none;
        }

        button {
            width: 100%;
            background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
            color: #fff;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 206, 162, 0.3);
        }

        .error {
            background-color: #fff5f5;
            color: #dc3545;
            border-left: 4px solid #dc3545;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
        }

        .register-link a {
            color: #43cea2;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            color: #185a9d;
        }

        .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: white;
            cursor: pointer;
        }

        .form-select:focus {
            border-color: #43cea2;
            box-shadow: 0 0 0 4px rgba(67, 206, 162, 0.1);
            outline: none;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Welcome Back</h1>
        <p class="subtitle">Login to your Jasain account</p>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username_or_email">Username or Email</label>
                <input type="text" id="username_or_email" name="username_or_email" value="<?= htmlspecialchars($_POST['username_or_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="role">Login As</label>
                <select id="role" name="role" required class="form-select">
                    <option value="">Select Role</option>
                    <option value="admin">Administrator</option>
                    <option value="provider">Service Provider</option>
                    <option value="customer">Customer</option>
                </select>
            </div>

            <button type="submit">Login</button>
        </form>

        <p class="register-link">Don't have an account? <a href="register.php">Create one</a></p>
        <p class="home-link">Back to <a href="../index.php">Homepage</a></p>

        <style>
            .home-link {
                text-align: center;
                margin-top: 10px;
                color: #6c757d;
                animation: fadeIn 0.5s ease-out;
            }

            .home-link a {
                color: #43cea2;
                text-decoration: none;
                font-weight: 600;
                transition: color 0.3s ease;
            }

            .home-link a:hover {
                color: #185a9d;
            }
        </style>
    </div>
</body>
</html>