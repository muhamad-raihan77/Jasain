<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

require_once '../includes/config.php';

// Fetch services with category and provider information
// Update the SQL query to include alphabetical sorting
$sql = "SELECT s.*, sc.category_name, u.username as provider_name 
        FROM services s 
        LEFT JOIN service_categories sc ON s.category_id = sc.category_id 
        LEFT JOIN users u ON s.provider_id = u.user_id 
        ORDER BY s.service_name ASC, sc.category_name ASC";

$stmt = $pdo->query($sql);

// Fetch categories for the modal
$categoryStmt = $pdo->query("SELECT * FROM service_categories ORDER BY category_name");
$categories = $categoryStmt->fetchAll();

// Fetch providers for the modal
$providerStmt = $pdo->query("SELECT user_id, username FROM users WHERE role = 'provider' ORDER BY username");
$providers = $providerStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Management - Jasain</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Add custom styles -->
    <head>
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <style>
            .transition-all { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
            
            .hover-scale:hover { 
                transform: scale(1.02);
                box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
            }
            
            .shadow-soft { 
                box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            }
            
            .btn-primary {
                @apply px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl 
                hover:from-blue-700 hover:to-indigo-700 transform hover:-translate-y-0.5 shadow-lg transition-all;
            }
            
            .btn-success {
                @apply px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-xl 
                hover:from-emerald-600 hover:to-teal-600 transform hover:-translate-y-0.5 shadow-lg transition-all;
            }
            
            .table-row-hover {
                animation: fadeIn 0.5s ease-out forwards;
                opacity: 0;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .action-button {
                @apply p-2.5 rounded-lg transition-all duration-200 hover:scale-110 hover:shadow-md;
            }
            
            .status-badge {
                @apply px-3 py-1.5 rounded-full font-medium text-xs transition-all duration-200 hover:scale-105;
            }
            
            .modal-content {
                animation: slideIn 0.3s ease-out;
            }
            
            @keyframes slideIn {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .shimmer {
                background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.2) 50%, transparent 100%);
                background-size: 200% 100%;
                animation: shimmer 1.5s infinite;
            }
            
            @keyframes shimmer {
                0% { background-position: -200% 0; }
                100% { background-position: 200% 0; }
            }
        </style>
    </head>
</style>
</head>
<body class="bg-gray-100">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64">
        <?php include 'components/header.php'; ?>
        
        <main class="p-8" data-aos="fade-up">
            <div class="bg-white rounded-2xl shadow-soft hover-scale transition-all">
                <div class="p-8 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-gray-50 to-white rounded-t-2xl">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-cog text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Services Management</h2>
                            <p class="text-gray-500 mt-1">Manage all available services</p>
                        </div>
                    </div>
                    <div class="space-x-4">
                        <button onclick="openCategoryModal()" class="btn-success">
                            <i class="fas fa-tags mr-2"></i>Manage Categories
                        </button>
                        <button onclick="openAddServiceModal()" class="btn-primary">
                            <i class="fas fa-plus mr-2"></i>Add New Service
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <div class="overflow-hidden rounded-lg border border-gray-200">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Service Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Provider</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <?php if ($stmt->rowCount() > 0): ?>
                                    <?php $i = 0; while($row = $stmt->fetch()): ?>
                                        <tr class="table-row-hover gradient-border" style="animation-delay: <?php echo $i * 0.1; ?>s">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['service_name']); ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($row['category_name']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($row['provider_name']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    <?php echo $row['status'] === 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                    <?php echo ucfirst($row['status']); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center space-x-3">
                                                    <button onclick="editService(<?php echo $row['service_id']; ?>)"
                                                            class="action-button text-blue-600 hover:bg-blue-50">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button onclick="toggleServiceStatus(<?php echo $row['service_id']; ?>, '<?php echo $row['status']; ?>')"
                                                            class="action-button text-yellow-600 hover:bg-yellow-50">
                                                        <i class="fas fa-power-off"></i>
                                                    </button>
                                                    <button onclick="deleteService(<?php echo $row['service_id']; ?>)"
                                                            class="action-button text-red-600 hover:bg-red-50">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php $i++; endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <i class="fas fa-inbox text-4xl mb-3"></i>
                                                <span>No services found</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Service Modal -->
    <div id="serviceModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-filter backdrop-blur-sm hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-6 border w-[500px] shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold" id="modalTitle">Add New Service</h3>
                <button onclick="closeServiceModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="serviceForm" class="space-y-4">
                <input type="hidden" name="service_id" id="serviceId">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Service Name</label>
                    <input type="text" name="service_name" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select name="category_id" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['category_id']; ?>">
                                <?php echo htmlspecialchars($category['category_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Provider</label>
                    <select name="provider_id" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <?php foreach ($providers as $provider): ?>
                            <option value="<?php echo $provider['user_id']; ?>">
                                <?php echo htmlspecialchars($provider['username']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Price (Rp)</label>
                    <input type="number" name="price" required min="0"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeServiceModal()"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Save Service
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Modal -->
    <div id="categoryModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-filter backdrop-blur-sm hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-6 border w-[400px] shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Manage Categories</h3>
                <button onclick="closeCategoryModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mb-4">
                <form id="categoryForm" class="space-y-4">
                    <input type="hidden" name="category_id" id="categoryId">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                        <input type="text" name="category_name" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="2"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Add Category
                        </button>
                    </div>
                </form>
            </div>
            <div class="mt-6">
                <h4 class="font-medium mb-3">Existing Categories</h4>
                <div class="space-y-2" id="categoriesList">
                    <?php foreach ($categories as $category): ?>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span><?php echo htmlspecialchars($category['category_name']); ?></span>
                            <div class="space-x-2">
                                <button onclick="editCategory(<?php echo $category['category_id']; ?>)"
                                        class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteCategory(<?php echo $category['category_id']; ?>)"
                                        class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            AOS.init({
                duration: 800,
                easing: 'ease-out-cubic',
                once: true
            });
            
            // Service Modal Functions
            function openAddServiceModal() {
                document.getElementById('modalTitle').textContent = 'Add New Service';
                document.getElementById('serviceId').value = '';
                document.getElementById('serviceForm').reset();
                document.getElementById('serviceModal').classList.remove('hidden');
            }
    
            function closeServiceModal() {
                document.getElementById('serviceModal').classList.add('hidden');
                document.getElementById('serviceForm').reset();
            }
    
            // Category Modal Functions
            function openCategoryModal() {
                document.getElementById('categoryModal').classList.remove('hidden');
            }
    
            function closeCategoryModal() {
                document.getElementById('categoryModal').classList.add('hidden');
                document.getElementById('categoryForm').reset();
            }
    
            // Form Submissions
            document.getElementById('serviceForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const isEdit = formData.get('service_id') !== '';
    
                fetch(`actions/${isEdit ? 'update' : 'add'}_service.php`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(isEdit ? 'Service updated successfully!' : 'Service added successfully!');
                        window.location.reload();
                    } else {
                        alert(data.message || 'Error processing service');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error processing service');
                });
            });
    
            document.getElementById('categoryForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const isEdit = formData.get('category_id') !== '';
    
                fetch(`actions/${isEdit ? 'update' : 'add'}_category.php`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(isEdit ? 'Category updated successfully!' : 'Category added successfully!');
                        window.location.reload();
                    } else {
                        alert(data.message || 'Error processing category');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error processing category');
                });
            });
    
            // Service Actions
            function editService(serviceId) {
                fetch(`actions/get_service.php?id=${serviceId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('modalTitle').textContent = 'Edit Service';
                            document.getElementById('serviceId').value = data.service.service_id;
                            const form = document.getElementById('serviceForm');
                            form.elements['service_name'].value = data.service.service_name;
                            form.elements['category_id'].value = data.service.category_id;
                            form.elements['provider_id'].value = data.service.provider_id;
                            form.elements['price'].value = data.service.price;
                            form.elements['description'].value = data.service.description;
                            form.elements['status'].value = data.service.status;
                            document.getElementById('serviceModal').classList.remove('hidden');
                        } else {
                            alert('Error fetching service details');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error fetching service details');
                    });
            }
    
            function toggleServiceStatus(serviceId, currentStatus) {
                if (confirm('Are you sure you want to change this service\'s status?')) {
                    const newStatus = currentStatus === 'available' ? 'unavailable' : 'available';
                    const formData = new FormData();
                    formData.append('service_id', serviceId);
                    formData.append('status', newStatus);
    
                    fetch('actions/toggle_service_status.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            alert(data.message || 'Error updating service status');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error updating service status');
                    });
                }
            }
    
            function deleteService(serviceId) {
                if (confirm('Are you sure you want to delete this service? This action cannot be undone.')) {
                    const formData = new FormData();
                    formData.append('service_id', serviceId);
    
                    fetch('actions/delete_service.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            alert(data.message || 'Error deleting service');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting service');
                    });
                }
            }
    
            // Category Actions
            function editCategory(categoryId) {
                fetch(`actions/get_category.php?id=${categoryId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const form = document.getElementById('categoryForm');
                            form.elements['category_id'].value = data.category.category_id;
                            form.elements['category_name'].value = data.category.category_name;
                            form.elements['description'].value = data.category.description;
                            form.querySelector('button[type="submit"]').textContent = 'Update Category';
                        } else {
                            alert('Error fetching category details');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error fetching category details');
                    });
            }
    
            function deleteCategory(categoryId) {
                if (confirm('Are you sure you want to delete this category? This will affect all services in this category.')) {
                    const formData = new FormData();
                    formData.append('category_id', categoryId);
    
                    fetch('actions/delete_category.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            alert(data.message || 'Error deleting category');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting category');
                    });
                }
            }
        </script>
    </body>
</html>