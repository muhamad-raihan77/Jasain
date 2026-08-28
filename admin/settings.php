<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

require_once '../includes/config.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$admin = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Jasain</title>
    <!-- Tailwind CSS v3 via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'slide-in-right': 'slideInRight 0.4s cubic-bezier(0.22, 0.61, 0.36, 1) forwards',
                        'slide-out-right': 'slideOutRight 0.3s forwards'
                    },
                    keyframes: {
                        slideInRight: {
                            '0%': { transform: 'translateX(100%)', opacity: 0 },
                            '100%': { transform: 'translateX(0)', opacity: 1 }
                        },
                        slideOutRight: {
                            '0%': { transform: 'translateX(0)', opacity: 1 },
                            '100%': { transform: 'translateX(100%)', opacity: 0 }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f6f9fc 0%, #eef2f7 100%);
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .input-field {
            @apply w-full px-4 py-3.5 rounded-xl border border-gray-200 bg-white/70 
            backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 
            focus:border-blue-500/50 transition-all duration-300 
            hover:bg-white/90 hover:shadow-md;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #4f46e5, #3b82f6);
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #4338ca, #2563eb);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        #toast {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transform: translateX(100%);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #toast.show {
            transform: translateX(0);
        }

        .form-section {
            animation: slideUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 min-h-screen">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64">
        <?php include 'components/header.php'; ?>
        
        <main class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Profile Settings Card -->
                <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-lg border border-gray-100 overflow-hidden card-hover form-section" style="animation-delay: 0.1s">
                    <div class="p-6 pb-4 bg-gradient-to-r from-blue-50 to-indigo-50">
                        <div class="inline-flex p-3 rounded-xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 text-blue-600 shadow-md float-animation mb-4">
                            <i class="fas fa-user-gear text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 text-transparent bg-clip-text">Profile Settings</h2>
                    </div>
                    <div class="p-6">
                        <form id="profileForm" class="space-y-6">
                            <div class="mb-6 transform transition-all duration-300 hover:scale-[1.01]">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                                <input type="text" name="full_name" value="<?php echo htmlspecialchars($admin['full_name']); ?>" 
                                       class="input-field" required>
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" 
                                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm hover:shadow-md" required>
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" name="phone_number" value="<?php echo htmlspecialchars($admin['phone_number']); ?>" 
                                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm hover:shadow-md">
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                                <textarea name="address" rows="3"
                                          class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm hover:shadow-md"><?php echo htmlspecialchars($admin['address']); ?></textarea>
                            </div>
                            <button type="submit" 
                                    class="px-5 py-3 w-full md:w-auto bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-indigo-800 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.99] focus:ring-4 focus:ring-blue-500/30 shadow-md">
                                <i class="fas fa-save mr-2"></i>Save Profile
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Password Settings Card -->
                <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-lg border border-gray-100 overflow-hidden card-hover form-section" style="animation-delay: 0.2s">
                    <div class="p-6 pb-4 bg-gradient-to-r from-blue-50 to-indigo-50">
                        <div class="inline-flex p-3 rounded-xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 text-blue-600 shadow-md float-animation mb-4">
                            <i class="fas fa-lock text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 text-transparent bg-clip-text">Change Password</h2>
                    </div>
                    <div class="p-6">
                        <form id="passwordForm" class="space-y-5">
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Current Password</label>
                                <input type="password" name="current_password" 
                                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm hover:shadow-md" required>
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                                <input type="password" name="new_password" 
                                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm hover:shadow-md" required>
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm New Password</label>
                                <input type="password" name="confirm_password" 
                                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm hover:shadow-md" required>
                            </div>
                            <button type="submit" 
                                    class="px-5 py-3 w-full md:w-auto bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-indigo-800 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.99] focus:ring-4 focus:ring-blue-500/30 shadow-md">
                                <i class="fas fa-key mr-2"></i>Change Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Enhanced Toast Notification -->
    <div id="toast" class="fixed bottom-6 right-6 z-50 p-4 min-w-[300px]">
        <div class="flex items-center space-x-3">
            <i class="fas fa-check-circle text-2xl"></i>
            <span id="toastMessage" class="font-medium"></span>
        </div>
    </div>
</body>
</html>