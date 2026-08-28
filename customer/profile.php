<?php
session_start();

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

require_once '../includes/config.php';

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    
    try {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone_number = ?, address = ? WHERE user_id = ?");
        $stmt->execute([$full_name, $email, $phone_number, $address, $_SESSION['user_id']]);
        $success = "Profile updated successfully!";
        
        // Refresh user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
    } catch(PDOException $e) {
        $error = "Update failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Customer Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50/30 to-purple-50 min-h-screen">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64 min-h-screen">
        <?php include 'components/header.php'; ?>
        
        <main class="p-8">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white/70 backdrop-blur-xl rounded-3xl shadow-xl border border-white/50 overflow-hidden" data-aos="fade-up">
                    <div class="p-10 border-b border-gray-100 bg-gradient-to-r from-blue-500/5 to-purple-500/5">
                        <div class="flex items-center space-x-6">
                            <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-4xl font-bold shadow-lg transform hover:scale-105 transition-transform duration-300">
                                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-gray-800 mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h1>
                                <p class="text-gray-600 flex items-center">
                                    <i class="fas fa-user text-blue-500 mr-2"></i>
                                    @<?php echo htmlspecialchars($user['username']); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-10">
                        <?php if (isset($success)): ?>
                            <div class="mb-6 p-4 bg-green-50/50 backdrop-blur-sm border border-green-200 text-green-600 rounded-2xl flex items-center">
                                <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center mr-4">
                                    <i class="fas fa-check-circle text-green-500"></i>
                                </div>
                                <p class="font-medium"><?php echo $success; ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($error)): ?>
                            <div class="mb-6 p-4 bg-red-50/50 backdrop-blur-sm border border-red-200 text-red-600 rounded-2xl flex items-center">
                                <div class="w-10 h-10 rounded-xl bg-red-500/10 flex items-center justify-center mr-4">
                                    <i class="fas fa-exclamation-circle text-red-500"></i>
                                </div>
                                <p class="font-medium"><?php echo $error; ?></p>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" class="space-y-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Full Name</label>
                                    <div class="relative">
                                        <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" 
                                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50 backdrop-blur-sm transition-all duration-200">
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Email</label>
                                    <div class="relative">
                                        <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
                                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50 backdrop-blur-sm transition-all duration-200">
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Phone Number</label>
                                    <div class="relative">
                                        <i class="fas fa-phone absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                        <input type="tel" name="phone_number" value="<?php echo htmlspecialchars($user['phone_number']); ?>" 
                                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50 backdrop-blur-sm transition-all duration-200">
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Member Since</label>
                                    <div class="relative">
                                        <i class="fas fa-calendar absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                        <input type="text" value="<?php echo date('F j, Y', strtotime($user['created_at'])); ?>" 
                                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 bg-gray-50 cursor-not-allowed" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Address</label>
                                <div class="relative">
                                    <i class="fas fa-location-dot absolute left-4 top-4 text-gray-400"></i>
                                    <textarea name="address" rows="4" 
                                              class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50 backdrop-blur-sm transition-all duration-200"><?php echo htmlspecialchars($user['address']); ?></textarea>
                                </div>
                            </div>

                            <div class="pt-6 border-t border-gray-100 flex justify-end">
                                <button type="submit" 
                                        class="px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 shadow-lg">
                                    <i class="fas fa-save mr-2"></i> Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>