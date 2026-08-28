<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

// Include database configuration
require_once '../includes/config.php';

// Fetch users from database using PDO from config.php
// Update the SQL query to order by full_name
$sql = "SELECT user_id, username, email, full_name, role, status 
        FROM users 
        ORDER BY full_name ASC";
$stmt = $pdo->query($sql);

// Add this after the query to track groups
$currentLetter = '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Jasain</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        .table-row {
            animation: slideIn 0.3s ease-out forwards;
            opacity: 0;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .hover-scale {
            transition: transform 0.2s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.02);
        }
        
        .modal-content {
            animation: modalSlideIn 0.3s ease-out;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .action-button {
            transition: all 0.2s ease;
        }
        
        .action-button:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }
        
        .status-badge {
            transition: all 0.3s ease;
        }
        
        .status-badge:hover {
            transform: scale(1.1);
        }
        
        .group-header {
            animation: slideDown 0.5s ease-out forwards;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .user-row {
            transition: all 0.3s ease;
        }
        
        .user-row:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .letter-divider {
            position: relative;
            overflow: hidden;
        }
        
        .letter-divider::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to right, currentColor, transparent);
        }
    </style>
</head>
<body class="bg-gray-100">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64">
        <?php include 'components/header.php'; ?>
        
        <main class="p-6 fade-in">
            <div class="bg-white rounded-lg shadow-lg hover-scale">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-gray-50 to-white">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">User Management</h2>
                        <p class="text-gray-600 mt-1">Manage all system users</p>
                    </div>
                    <button onclick="openAddUserModal()" 
                            class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transform hover:-translate-y-1 transition-all duration-200 flex items-center space-x-2 shadow-md">
                        <i class="fas fa-plus"></i>
                        <span>Add New User</span>
                    </button>
                </div>
                <div class="p-6">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-blue-50 to-indigo-50">
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            <?php 
                            if ($stmt->rowCount() > 0): 
                                $i = 0;
                                while($row = $stmt->fetch()):
                                    $firstLetter = strtoupper(substr($row['full_name'], 0, 1));
                                    
                                    // Add group header when letter changes
                                    if ($firstLetter !== $currentLetter):
                                        $currentLetter = $firstLetter;
                            ?>
                                        <tr class="bg-gradient-to-r from-gray-50 to-white" 
                                            data-aos="fade-right" 
                                            data-aos-delay="<?php echo $i * 50; ?>">
                                            <td colspan="6" class="px-6 py-3">
                                                <div class="flex items-center space-x-2">
                                                    <span class="text-2xl font-bold text-gray-400"><?php echo $currentLetter; ?></span>
                                                    <div class="h-px flex-1 bg-gradient-to-r from-gray-200 to-transparent"></div>
                                                </div>
                                            </td>
                                        </tr>
                            <?php 
                                    endif;
                            ?>
                                    <tr class="hover:bg-gray-50 transition-all duration-200 transform hover:scale-[1.01]" 
                                        data-aos="fade-up" 
                                        data-aos-delay="<?php echo $i * 100; ?>">
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($row['username']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                <?php echo $row['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 
                                                    ($row['role'] === 'provider' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'); ?>">
                                                <?php echo ucfirst($row['role']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                <?php echo $row['status'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                <?php echo $row['status'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex space-x-3">
                                                <a href="edit_user.php?id=<?php echo $row['user_id']; ?>" 
                                                   class="action-button text-blue-600 hover:text-blue-800 bg-blue-50 p-2 rounded-lg">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="toggleUserStatus(<?php echo $row['user_id']; ?>, <?php echo $row['status']; ?>)"
                                                        class="action-button text-yellow-600 hover:text-yellow-800 bg-yellow-50 p-2 rounded-lg">
                                                    <i class="fas fa-power-off"></i>
                                                </button>
                                                <button onclick="deleteUser(<?php echo $row['user_id']; ?>)"
                                                        class="action-button text-red-600 hover:text-red-800 bg-red-50 p-2 rounded-lg">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                            <?php 
                                    $i++;
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No users found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add User Modal -->
    <div id="addUserModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-8 border w-[450px] shadow-2xl rounded-2xl bg-white modal-content">
            <div class="absolute top-4 right-4">
                <button onclick="closeAddUserModal()" 
                        class="text-gray-400 hover:text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg p-2 transition-all duration-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mt-2">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Add New User</h3>
                <form id="addUserForm" class="space-y-4">
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="username" required 
                                class="pl-10 w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block transition-all duration-200">
                        </div>
                    </div>
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" required 
                                class="pl-10 w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block transition-all duration-200">
                        </div>
                    </div>
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" name="email" required 
                                class="pl-10 w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block transition-all duration-200">
                        </div>
                    </div>
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                                <i class="fas fa-id-card"></i>
                            </span>
                            <input type="text" name="full_name" required 
                                class="pl-10 w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block transition-all duration-200">
                        </div>
                    </div>
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                                <i class="fas fa-phone"></i>
                            </span>
                            <input type="tel" name="phone_number" 
                                class="pl-10 w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block transition-all duration-200">
                        </div>
                    </div>
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <div class="relative">
                            <span class="absolute top-3 left-0 pl-3 flex items-center text-gray-500">
                                <i class="fas fa-map-marker-alt"></i>
                            </span>
                            <textarea name="address" rows="3" 
                                class="pl-10 w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block transition-all duration-200"></textarea>
                        </div>
                    </div>
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                                <i class="fas fa-user-tag"></i>
                            </span>
                            <select name="role" required 
                                class="pl-10 w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block transition-all duration-200">
                                <option value="admin">Admin</option>
                                <option value="provider">Provider</option>
                                <option value="customer">Customer</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" onclick="closeAddUserModal()" 
                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 focus:ring-2 focus:ring-gray-300 transition-all duration-200">
                            Cancel
                        </button>
                        <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-300 transition-all duration-200">
                            Add User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Before closing body tag -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true
        });
    </script>
    <script>
        function openAddUserModal() {
            document.getElementById('addUserModal').classList.remove('hidden');
        }

        function closeAddUserModal() {
            document.getElementById('addUserModal').classList.add('hidden');
            document.getElementById('addUserForm').reset();
        }

        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('actions/add_user.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('User added successfully!');
                    window.location.reload();
                } else {
                    alert(data.message || 'Error adding user');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding user');
            });
        });

        function toggleUserStatus(userId, currentStatus) {
            if (confirm('Are you sure you want to change this user\'s status?')) {
                const newStatus = currentStatus ? 0 : 1;
                const formData = new FormData();
                formData.append('user_id', userId);
                formData.append('new_status', newStatus);

                fetch('actions/toggle_user_status.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert(data.message || 'Error updating user status');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating user status');
                });
            }
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                const formData = new FormData();
                formData.append('user_id', userId);

                fetch('actions/delete_user.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert(data.message || 'Error deleting user');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting user');
                });
            }
        }
    </script>
</body>
</html>