<?php
session_start();

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header('Location: ../user/login.php');
    exit();
}

require_once '../includes/config.php';

// Fetch provider's services
$provider_id = $_SESSION['user_id'];
$sql = "SELECT s.*, sc.category_name 
        FROM services s 
        LEFT JOIN service_categories sc ON s.category_id = sc.category_id 
        WHERE s.provider_id = ? 
        ORDER BY s.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$provider_id]);

// Fetch categories for the modal
$categoryStmt = $pdo->query("SELECT * FROM service_categories ORDER BY category_name");
$categories = $categoryStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Services - Provider Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Add AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200">
    <?php include 'components/header.php'; ?>
    
    <div class="flex">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-8" data-aos="fade-down">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">My Services</h1>
                        <p class="text-gray-600">Manage and organize your service offerings</p>
                    </div>
                    <button onclick="openAddServiceModal()" 
                            class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-plus mr-2"></i>
                        Add New Service
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Service Name</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if ($stmt->rowCount() > 0): ?>
                                    <?php while($row = $stmt->fetch()): ?>
                                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-semibold text-gray-900 mb-1"><?php echo htmlspecialchars($row['service_name']); ?></div>
                                                <div class="text-xs text-gray-500 line-clamp-2"><?php echo htmlspecialchars($row['description']); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1.5 text-xs font-medium bg-blue-50 text-blue-700 rounded-full border border-blue-100">
                                                    <?php echo htmlspecialchars($row['category_name']); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-semibold text-gray-900">
                                                    Rp <?php echo number_format($row['price'], 0, ',', '.'); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1.5 text-xs font-medium rounded-full 
                                                    <?php echo $row['status'] === 'available' ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-red-50 text-red-700 border border-red-100'; ?>">
                                                    <?php echo ucfirst($row['status']); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex space-x-3">
                                                    <button onclick="editService(<?php echo $row['service_id']; ?>)" 
                                                            class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-all duration-200">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button onclick="toggleServiceStatus(<?php echo $row['service_id']; ?>, '<?php echo $row['status']; ?>')"
                                                            class="p-2 text-yellow-600 hover:text-yellow-800 hover:bg-yellow-50 rounded-lg transition-all duration-200">
                                                        <i class="fas fa-power-off"></i>
                                                    </button>
                                                    <button onclick="deleteService(<?php echo $row['service_id']; ?>)"
                                                            class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-all duration-200">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center">
                                            <div class="flex flex-col items-center">
                                                <i class="fas fa-box-open text-4xl text-gray-400 mb-3"></i>
                                                <p class="text-gray-500 mb-1">No services found</p>
                                                <p class="text-sm text-gray-400">Start by adding your first service!</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Enhanced Modal -->
            <div id="serviceModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden items-center justify-center z-50">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 transform transition-all duration-300">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-800" id="modalTitle">Add New Service</h3>
                            <button onclick="closeServiceModal()" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full p-2 transition-all duration-200">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <form id="serviceForm" class="space-y-5">
                            <input type="hidden" name="service_id" id="serviceId">
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Service Name</label>
                                <input type="text" name="service_name" id="serviceName" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                <select name="category_id" id="categoryId" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['category_id']; ?>">
                                            <?php echo htmlspecialchars($category['category_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea name="description" id="serviceDescription" rows="3" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Price (Rp)</label>
                                <input type="number" name="price" id="servicePrice" required min="0"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            </div>

                            <button type="submit" 
                                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-2.5 px-4 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 transform hover:-translate-y-1 shadow-md hover:shadow-lg">
                                Save Service
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });

        // Modal functions
        function openAddServiceModal() {
            document.getElementById('modalTitle').textContent = 'Add New Service';
            document.getElementById('serviceForm').reset();
            document.getElementById('serviceId').value = '';
            document.getElementById('serviceModal').style.display = 'flex';
        }

        function closeServiceModal() {
            document.getElementById('serviceModal').style.display = 'none';
        }

        // Service operations
        async function editService(serviceId) {
            try {
                const response = await fetch(`actions/get_service.php?id=${serviceId}`);
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('modalTitle').textContent = 'Edit Service';
                    document.getElementById('serviceId').value = data.service.service_id;
                    document.getElementById('serviceName').value = data.service.service_name;
                    document.getElementById('categoryId').value = data.service.category_id;
                    document.getElementById('serviceDescription').value = data.service.description;
                    document.getElementById('servicePrice').value = data.service.price;
                    document.getElementById('serviceModal').style.display = 'flex';
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        async function toggleServiceStatus(serviceId, currentStatus) {
            if (confirm('Are you sure you want to change this service\'s status?')) {
                try {
                    const response = await fetch('actions/toggle_service_status.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `service_id=${serviceId}&status=${currentStatus === 'available' ? 'unavailable' : 'available'}`
                    });
                    
                    if (response.ok) {
                        location.reload();
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }
        }

        async function deleteService(serviceId) {
            if (confirm('Are you sure you want to delete this service?')) {
                try {
                    const response = await fetch('actions/delete_service.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `service_id=${serviceId}`
                    });
                    
                    if (response.ok) {
                        location.reload();
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }
        }

        // Form submission
        document.getElementById('serviceForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const serviceId = formData.get('service_id');
            const url = serviceId ? 'actions/update_service.php' : 'actions/add_service.php';
            
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    body: new URLSearchParams(formData)
                });
                
                if (response.ok) {
                    location.reload();
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });
    </script>
</body>
</html>