<?php
session_start();

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header('Location: ../user/login.php');
    exit();
}

require_once '../includes/config.php';

// Fetch provider's orders
$provider_id = $_SESSION['user_id'];
// Update the SQL query to include service_date, total_amount, and notes
$sql = "SELECT o.*, u.username as customer_name, u.email as customer_email, s.service_name 
        FROM orders o
        LEFT JOIN users u ON o.customer_id = u.user_id
        LEFT JOIN services s ON o.service_id = s.service_id
        WHERE s.provider_id = ?
        ORDER BY o.order_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$provider_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Provider Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200">
    <?php include 'components/header.php'; ?>
    
    <div class="flex">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="mb-8" data-aos="fade-down">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Orders Management</h1>
                    <p class="text-gray-600">Track and manage your service orders</p>
                </div>

                <!-- Order Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8" data-aos="fade-up">
                    <div class="bg-white rounded-xl p-6 shadow-md border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-clock text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">Pending</h3>
                                <p class="text-2xl font-semibold text-gray-800">
                                    <?php
                                    $pendingStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o JOIN services s ON o.service_id = s.service_id WHERE s.provider_id = ? AND o.status = 'pending'");
                                    $pendingStmt->execute([$provider_id]);
                                    echo $pendingStmt->fetchColumn();
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-md border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-yellow-100 p-3 rounded-full">
                                <i class="fas fa-spinner text-yellow-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">In Progress</h3>
                                <p class="text-2xl font-semibold text-gray-800">
                                    <?php
                                    $progressStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o JOIN services s ON o.service_id = s.service_id WHERE s.provider_id = ? AND o.status = 'confirmed'");
                                    $progressStmt->execute([$provider_id]);
                                    echo $progressStmt->fetchColumn();
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-md border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">Completed</h3>
                                <p class="text-2xl font-semibold text-gray-800">
                                    <?php
                                    $completedStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o JOIN services s ON o.service_id = s.service_id WHERE s.provider_id = ? AND o.status = 'completed'");
                                    $completedStmt->execute([$provider_id]);
                                    echo $completedStmt->fetchColumn();
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-md border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-red-100 p-3 rounded-full">
                                <i class="fas fa-times text-red-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">Cancelled</h3>
                                <p class="text-2xl font-semibold text-gray-800">
                                    <?php
                                    $cancelledStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o JOIN services s ON o.service_id = s.service_id WHERE s.provider_id = ? AND o.status = 'cancelled'");
                                    $cancelledStmt->execute([$provider_id]);
                                    echo $cancelledStmt->fetchColumn();
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Order ID</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Service</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Service Date</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Amount</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Order Date</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if ($stmt->rowCount() > 0): ?>
                                    <?php while($row = $stmt->fetch()): ?>
                                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                                            <td class="px-6 py-4">
                                                <span class="text-sm font-medium text-gray-900">#<?php echo $row['order_id']; ?></span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['service_name']); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['customer_name']); ?></div>
                                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($row['customer_email']); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">
                                                    <?php echo date('d M Y', strtotime($row['service_date'])); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    Rp <?php echo number_format($row['total_amount'], 0, ',', '.'); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <?php
                                                $statusClasses = [
                                                    'pending' => 'bg-yellow-50 text-yellow-700 border border-yellow-100',
                                                    'confirmed' => 'bg-blue-50 text-blue-700 border border-blue-100',
                                                    'completed' => 'bg-green-50 text-green-700 border border-green-100',
                                                    'cancelled' => 'bg-red-50 text-red-700 border border-red-100'
                                                ];
                                                $statusClass = $statusClasses[$row['status']] ?? '';
                                                ?>
                                                <span class="px-3 py-1.5 text-xs font-medium rounded-full <?php echo $statusClass; ?>">
                                                    <?php echo ucfirst($row['status']); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-500">
                                                    <?php echo date('d M Y, H:i', strtotime($row['order_date'])); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex space-x-3">
                                                    <button onclick="viewOrderDetails(<?php echo $row['order_id']; ?>)" 
                                                            class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-all duration-200">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <?php if ($row['status'] !== 'completed'): ?>
                                                        <button onclick="updateOrderStatus(<?php echo $row['order_id']; ?>, '<?php echo $row['status']; ?>')"
                                                                class="p-2 text-yellow-600 hover:text-yellow-800 hover:bg-yellow-50 rounded-lg transition-all duration-200">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="px-6 py-8 text-center">
                                            <div class="flex flex-col items-center">
                                                <i class="fas fa-inbox text-4xl text-gray-400 mb-3"></i>
                                                <p class="text-gray-500 mb-1">No orders found</p>
                                                <p class="text-sm text-gray-400">Orders will appear here when customers make purchases</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Order Details Modal -->
            <div id="orderDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all duration-300">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-800">Order Details</h3>
                            <button onclick="closeOrderModal()" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full p-2 transition-all duration-200">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div id="orderDetailsContent" class="space-y-6">
                            <!-- Content will be populated by JavaScript -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Status Modal -->
            <div id="updateStatusModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 transform transition-all duration-300">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-800">Update Order Status</h3>
                            <button onclick="closeStatusModal()" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full p-2 transition-all duration-200">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <form id="updateStatusForm" class="space-y-4">
                            <input type="hidden" id="updateOrderId" name="order_id">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" id="orderStatus" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-2.5 px-4 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 transform hover:-translate-y-1 shadow-md hover:shadow-lg">
                                Update Status
                            </button>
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

        // Update the order details modal content in the JavaScript section
        function viewOrderDetails(orderId) {
            fetch(`actions/get_order_details.php?id=${orderId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const order = data.order;
                        document.getElementById('orderDetailsContent').innerHTML = `
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Order ID</p>
                                    <p class="font-medium">#${order.order_id}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Order Date</p>
                                    <p class="font-medium">${new Date(order.order_date).toLocaleString()}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Service Date</p>
                                    <p class="font-medium">${new Date(order.service_date).toLocaleDateString()}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Customer</p>
                                    <p class="font-medium">${order.customer_name}</p>
                                    <p class="text-sm text-gray-500">${order.customer_email}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Service</p>
                                    <p class="font-medium">${order.service_name}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Total Amount</p>
                                    <p class="font-medium">Rp ${parseInt(order.total_amount).toLocaleString('id-ID')}</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-sm text-gray-500 mb-1">Notes</p>
                                    <p class="font-medium">${order.notes || '-'}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Status</p>
                                    <span class="px-3 py-1.5 text-xs font-medium rounded-full ${getStatusClass(order.status)}">
                                        ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
                                    </span>
                                </div>
                            </div>
                        `;
                        document.getElementById('orderDetailsModal').style.display = 'flex';
                    }
                });
        }

        function updateOrderStatus(orderId, currentStatus) {
            // Prevent updating completed orders
            if (currentStatus === 'completed') {
                alert('Completed orders cannot be modified.');
                return;
            }
            
            document.getElementById('updateOrderId').value = orderId;
            document.getElementById('orderStatus').value = currentStatus;
            document.getElementById('updateStatusModal').style.display = 'flex';
        }

        function closeOrderModal() {
            document.getElementById('orderDetailsModal').style.display = 'none';
        }

        function closeStatusModal() {
            document.getElementById('updateStatusModal').style.display = 'none';
        }

        function getStatusClass(status) {
            const classes = {
                'pending': 'bg-yellow-50 text-yellow-700 border border-yellow-100',
                'confirmed': 'bg-blue-50 text-blue-700 border border-blue-100',
                'completed': 'bg-green-50 text-green-700 border border-green-100',
                'cancelled': 'bg-red-50 text-red-700 border border-red-100'
            };
            return classes[status] || '';
        }

        document.getElementById('updateStatusForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            try {
                const response = await fetch('actions/update_order_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(new FormData(this))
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