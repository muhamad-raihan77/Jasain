<?php
session_start();

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header('Location: ../user/login.php');
    exit();
}

require_once '../includes/config.php';

// Fetch provider's details
$provider_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ? AND role = 'provider'");
$stmt->execute([$provider_id]);
$provider = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Provider Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <?php include 'components/header.php'; ?>
    
    <div class="flex h-screen">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-7xl mx-auto">
                <div class="mb-8 text-center" data-aos="fade-down">
                    <h1 class="text-4xl font-bold text-gray-800 mb-3">Profile Settings</h1>
                    <p class="text-lg text-gray-600">Manage your account information and preferences</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    <!-- Profile Summary Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 sticky top-8" data-aos="fade-up">
                            <div class="text-center mb-8">
                                <div class="w-32 h-32 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full mx-auto flex items-center justify-center mb-6">
                                    <span class="text-5xl text-white font-bold">
                                        <?php echo strtoupper(substr($provider['username'], 0, 1)); ?>
                                    </span>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($provider['full_name']); ?></h2>
                                <p class="text-gray-500 text-lg">@<?php echo htmlspecialchars($provider['username']); ?></p>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-center text-gray-600 p-3 bg-gray-50 rounded-xl">
                                    <i class="fas fa-envelope w-6 mr-3 text-blue-500"></i>
                                    <span class="text-sm"><?php echo htmlspecialchars($provider['email']); ?></span>
                                </div>
                                <div class="flex items-center text-gray-600 p-3 bg-gray-50 rounded-xl">
                                    <i class="fas fa-phone w-6 mr-3 text-green-500"></i>
                                    <span class="text-sm"><?php echo htmlspecialchars($provider['phone_number'] ?? 'Not set'); ?></span>
                                </div>
                                <div class="flex items-center text-gray-600 p-3 bg-gray-50 rounded-xl">
                                    <i class="fas fa-map-marker-alt w-6 mr-3 text-red-500"></i>
                                    <span class="text-sm"><?php echo htmlspecialchars($provider['address'] ?? 'Not set'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Form -->
                    <div class="lg:col-span-3">
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8" data-aos="fade-up" data-aos-delay="100">
                            <form id="profileForm" class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">Username</label>
                                        <input type="text" value="<?php echo htmlspecialchars($provider['username']); ?>" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 text-gray-500" disabled>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">Full Name</label>
                                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($provider['full_name']); ?>"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white hover:bg-gray-50 transition-colors">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">Email</label>
                                        <input type="email" name="email" value="<?php echo htmlspecialchars($provider['email']); ?>"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white hover:bg-gray-50 transition-colors">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">Phone Number</label>
                                        <input type="tel" name="phone_number" value="<?php echo htmlspecialchars($provider['phone_number'] ?? ''); ?>"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white hover:bg-gray-50 transition-colors">
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Address</label>
                                    <textarea name="address" rows="3" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white hover:bg-gray-50 transition-colors"
                                    ><?php echo htmlspecialchars($provider['address'] ?? ''); ?></textarea>
                                </div>
                                <div class="pt-6">
                                    <button type="submit" 
                                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 px-6 rounded-xl hover:from-blue-700 hover:to-indigo-700 transform hover:-translate-y-1 transition-all duration-300 font-semibold text-lg shadow-lg hover:shadow-xl">
                                        Update Profile
                                    </button>
                                </div>
                            </form>

                            <!-- Password Change Form -->
                            <div class="mt-12 pt-8 border-t border-gray-200">
                                <h3 class="text-2xl font-bold text-gray-800 mb-6">Change Password</h3>
                                <form id="passwordForm" class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-2">
                                            <label class="block text-sm font-semibold text-gray-700">Current Password</label>
                                            <input type="password" name="current_password" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white hover:bg-gray-50 transition-colors">
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-semibold text-gray-700">New Password</label>
                                            <input type="password" name="new_password" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white hover:bg-gray-50 transition-colors">
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label class="block text-sm font-semibold text-gray-700">Confirm New Password</label>
                                            <input type="password" name="confirm_password" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white hover:bg-gray-50 transition-colors">
                                        </div>
                                    </div>
                                    <button type="submit" 
                                        class="w-full bg-gradient-to-r from-gray-700 to-gray-800 text-white py-4 px-6 rounded-xl hover:from-gray-800 hover:to-gray-900 transform hover:-translate-y-1 transition-all duration-300 font-semibold text-lg shadow-lg hover:shadow-xl">
                                        Change Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Enhanced Toast Notification -->
    <div id="toast" class="fixed bottom-6 right-6 bg-white rounded-xl shadow-xl border border-gray-100 p-6 transform translate-y-full opacity-0 transition-all duration-300">
        <div class="flex items-center">
            <i id="toastIcon" class="mr-4 text-2xl"></i>
            <p id="toastMessage" class="text-base font-medium"></p>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            const toastIcon = document.getElementById('toastIcon');

            toastMessage.textContent = message;
            
            if (type === 'success') {
                toastIcon.className = 'fas fa-check-circle text-green-500 mr-3 text-xl';
            } else {
                toastIcon.className = 'fas fa-exclamation-circle text-red-500 mr-3 text-xl';
            }

            toast.classList.remove('translate-y-full', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-full', 'opacity-0');
            }, 3000);
        }

        document.getElementById('profileForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            try {
                const response = await fetch('actions/update_profile.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(new FormData(this))
                });
                
                const data = await response.json();
                if (data.success) {
                    showToast('Profile updated successfully');
                } else {
                    showToast(data.message || 'Failed to update profile', 'error');
                }
            } catch (error) {
                showToast('An error occurred', 'error');
            }
        });

        document.getElementById('passwordForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const newPassword = this.new_password.value;
            const confirmPassword = this.confirm_password.value;

            if (newPassword !== confirmPassword) {
                showToast('New passwords do not match', 'error');
                return;
            }

            try {
                const response = await fetch('actions/update_password.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(new FormData(this))
                });
                
                const data = await response.json();
                if (data.success) {
                    showToast('Password updated successfully');
                    this.reset();
                } else {
                    showToast(data.message || 'Failed to update password', 'error');
                }
            } catch (error) {
                showToast('An error occurred', 'error');
            }
        });
    </script>
</body>
</html>