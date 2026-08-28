<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

require_once '../includes/config.php';

// Fetch orders with related information
// Update the SQL query to include alphabetical sorting
$sql = "SELECT o.*, 
        u.username as customer_name, 
        u.email as customer_email,
        s.service_name,
        s.price,
        p.username as provider_name
        FROM orders o
        LEFT JOIN users u ON o.customer_id = u.user_id
        LEFT JOIN services s ON o.service_id = s.service_id
        LEFT JOIN users p ON s.provider_id = p.user_id
        ORDER BY u.username ASC, o.order_date DESC";
$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management - Jasain</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        /* Enhanced styling */
        .status-badge {
            @apply px-4 py-1.5 text-xs font-semibold rounded-full transition-all duration-300;
            backdrop-filter: blur(4px);
        }
        .status-pending {
            @apply bg-gradient-to-r from-yellow-100 to-amber-100 text-yellow-800 border border-yellow-200 shadow-sm hover:shadow-yellow-100;
        }
        .status-confirmed {
            @apply bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-800 border border-blue-200 shadow-sm hover:shadow-blue-100;
        }
        .status-completed {
            @apply bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 border border-green-200 shadow-sm hover:shadow-green-100;
        }
        .status-cancelled {
            @apply bg-gradient-to-r from-red-100 to-rose-100 text-red-800 border border-red-200 shadow-sm hover:shadow-red-100;
        }
        .hover-card {
            @apply transition-all duration-300 hover:shadow-xl hover:bg-gradient-to-r hover:from-gray-50 hover:to-white transform hover:scale-[1.01];
        }
        .action-button {
            @apply p-2.5 rounded-lg transition-all duration-300 hover:scale-110 hover:shadow-md;
        }
        .table-row {
            animation: fadeIn 0.6s ease-out forwards;
            opacity: 0;
            transform-origin: center;
        }
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(10px) scale(0.98);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1);
            }
        }
        .modal-content {
            animation: modalSlide 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes modalSlide {
            from { 
                opacity: 0; 
                transform: translateY(-30px) scale(0.95);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1);
            }
        }
        .table-header {
            @apply bg-gradient-to-r from-gray-50 via-gray-100 to-gray-50 text-gray-600 font-semibold;
        }
        .table-cell {
            @apply transition-colors duration-200;
        }
        tr:hover .table-cell {
            @apply bg-blue-50/30;
        }
    </style>
</head>
<body class="bg-gray-100">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64">
        <?php include 'components/header.php'; ?>
        
        <main class="p-8" data-aos="fade-up">
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all">
                <div class="p-8 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white rounded-t-2xl">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Orders Management</h2>
                                <p class="text-gray-500 mt-1">Manage all customer orders</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <span class="status-badge status-pending hover:scale-105 transition-transform">Pending</span>
                            <span class="status-badge status-confirmed hover:scale-105 transition-transform">Confirmed</span>
                            <span class="status-badge status-completed hover:scale-105 transition-transform">Completed</span>
                            <span class="status-badge status-cancelled hover:scale-105 transition-transform">Cancelled</span>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-50 to-white">
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Order ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Provider</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <?php if ($stmt->rowCount() > 0): ?>
                                    <?php $i = 0; while($row = $stmt->fetch()): ?>
                                        <tr class="hover-card table-row" style="animation-delay: <?php echo $i * 0.1; ?>s">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="text-sm font-medium text-gray-900">#<?php echo $row['order_id']; ?></span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['customer_name']); ?></div>
                                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($row['customer_email']); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900"><?php echo htmlspecialchars($row['service_name']); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900"><?php echo htmlspecialchars($row['provider_name']); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900"><?php echo date('d M Y', strtotime($row['order_date'])); ?></div>
                                                <div class="text-sm text-gray-500"><?php echo date('H:i', strtotime($row['order_date'])); ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    Rp <?php echo number_format($row['total_amount'], 0, ',', '.'); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                                    <?php echo ucfirst($row['status']); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <button onclick="viewOrderDetails(<?php echo $row['order_id']; ?>)" 
                                                        class="action-button text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded-full p-2 transition-all duration-300">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <i class="fas fa-inbox text-4xl mb-3"></i>
                                                <span>No orders found</span>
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

    <!-- Order Details Modal -->
    <div id="orderDetailsModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-6 border w-[600px] shadow-xl rounded-xl bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Order Details</h3>
                <button onclick="closeOrderModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="orderDetailsContent" class="space-y-4">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div id="statusModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-6 border w-[400px] shadow-xl rounded-xl bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Update Order Status</h3>
                <button onclick="closeStatusModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="updateStatusForm" class="space-y-4">
                <input type="hidden" id="updateOrderId" name="order_id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" id="orderStatus" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeStatusModal()" 
                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true
        });

        function viewOrderDetails(orderId) {
            fetch(`actions/get_order_details.php?id=${orderId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const order = data.order;
                        document.getElementById('orderDetailsContent').innerHTML = `
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Order ID</p>
                                    <p class="font-medium">#${order.order_id}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Status</p>
                                    <span class="status-badge status-${order.status.toLowerCase()}">${order.status}</span>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Customer</p>
                                    <p class="font-medium">${order.customer_name}</p>
                                    <p class="text-sm text-gray-500">${order.customer_email}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Service Provider</p>
                                    <p class="font-medium">${order.provider_name}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Service</p>
                                    <p class="font-medium">${order.service_name}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Amount</p>
                                    <p class="font-medium">Rp ${Number(order.total_amount).toLocaleString('id-ID')}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Order Date</p>
                                    <p class="font-medium">${new Date(order.order_date).toLocaleDateString('id-ID')}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Service Date</p>
                                    <p class="font-medium">${new Date(order.service_date).toLocaleDateString('id-ID')}</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-sm text-gray-500">Notes</p>
                                    <p class="font-medium">${order.notes || '-'}</p>
                                </div>
                            </div>
                        `;
                        document.getElementById('orderDetailsModal').classList.remove('hidden');
                    } else {
                        alert('Error fetching order details');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error fetching order details');
                });
        }

        function updateOrderStatus(orderId, currentStatus) {
            document.getElementById('updateOrderId').value = orderId;
            document.getElementById('orderStatus').value = currentStatus;
            document.getElementById('statusModal').classList.remove('hidden');
        }

        function closeOrderModal() {
            document.getElementById('orderDetailsModal').classList.add('hidden');
        }

        function closeStatusModal() {
            document.getElementById('statusModal').classList.add('hidden');
        }

        document.getElementById('updateStatusForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('actions/update_order_status.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Error updating order status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating order status');
            });
        });
    </script>
</body>
</html>

<!-- Remove Status Update Modal since it's no longer needed -->