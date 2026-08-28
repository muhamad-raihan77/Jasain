<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

require_once '../includes/config.php';

// Fetch all providers
$stmt = $pdo->query("SELECT user_id, username, full_name FROM users WHERE role = 'provider' ORDER BY full_name");
$providers = $stmt->fetchAll();

// Fetch recent payroll records
$stmt = $pdo->prepare("
    SELECT p.*, u.full_name, u.username 
    FROM payroll p 
    JOIN users u ON p.user_id = u.user_id 
    ORDER BY p.created_at DESC
");
$stmt->execute();
$payrolls = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Management - Jasain Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hover-scale {
            transition: transform 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.02);
        }

        .slide-in {
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64 p-8">
        <div class="flex justify-between items-center mb-8 fade-in">
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <i class="fas fa-money-check-alt text-blue-600"></i>
                Payroll Management
            </h1>
            <button onclick="openAddPayrollModal()" 
                    class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center gap-2">
                <i class="fas fa-plus"></i>
                Add New Payroll
            </button>
        </div>

        <!-- Payroll List -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-scale">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Provider</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Period</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($payrolls as $index => $payroll): ?>
                        <tr class="hover:bg-gray-50 transition-colors slide-in" style="animation-delay: <?= $index * 0.1 ?>s">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0 mr-3">
                                        <div class="h-full w-full rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                                            <span class="text-blue-600 font-semibold"><?= strtoupper(substr($payroll['full_name'], 0, 2)) ?></span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900"><?= htmlspecialchars($payroll['full_name']) ?></div>
                                        <div class="text-sm text-gray-500"><?= htmlspecialchars($payroll['username']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 font-medium">
                                    <?= date('M d, Y', strtotime($payroll['payment_period_start'])) ?> - 
                                    <?= date('M d, Y', strtotime($payroll['payment_period_end'])) ?>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    <i class="far fa-calendar-alt mr-1"></i>
                                    Payment: <?= date('M d, Y', strtotime($payroll['payment_date'])) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-900">
                                    Rp <?= number_format($payroll['amount'], 0, ',', '.') ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    <?php
                                    switch($payroll['status']) {
                                        case 'paid':
                                            echo 'bg-green-100 text-green-800 border border-green-200';
                                            break;
                                        case 'pending':
                                            echo 'bg-yellow-100 text-yellow-800 border border-yellow-200';
                                            break;
                                        case 'cancelled':
                                            echo 'bg-red-100 text-red-800 border border-red-200';
                                            break;
                                    }
                                    ?>">
                                    <i class="fas fa-circle text-[8px] mr-2 my-auto"></i>
                                    <?= ucfirst($payroll['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium">
                                <?php if($payroll['status'] === 'pending'): ?>
                                <div class="flex gap-2">
                                    <button onclick="updatePayrollStatus(<?= $payroll['payroll_id'] ?>, 'paid')" 
                                            class="text-green-600 hover:text-green-900 transition-colors duration-200 flex items-center gap-1 hover:bg-green-50 px-2 py-1 rounded">
                                        <i class="fas fa-check"></i>
                                        <span>Mark as Paid</span>
                                    </button>
                                    <button onclick="updatePayrollStatus(<?= $payroll['payroll_id'] ?>, 'cancelled')" 
                                            class="text-red-600 hover:text-red-900 transition-colors duration-200 flex items-center gap-1 hover:bg-red-50 px-2 py-1 rounded">
                                        <i class="fas fa-times"></i>
                                        <span>Cancel</span>
                                    </button>
                                </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Payroll Modal -->
    <div id="addPayrollModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden overflow-y-auto h-full w-full backdrop-blur-sm transition-all duration-300">
        <div class="relative top-20 mx-auto p-8 border w-[500px] shadow-2xl rounded-2xl bg-white transform transition-all duration-300 opacity-0 translate-y-4" id="modalContent">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Add New Payroll</h3>
                <form id="addPayrollForm" action="actions/add_payroll.php" method="POST">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="provider">
                            Provider
                        </label>
                        <select name="user_id" id="provider" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                            <option value="">Select Provider</option>
                            <?php foreach ($providers as $provider): ?>
                                <option value="<?= $provider['user_id'] ?>">
                                    <?= htmlspecialchars($provider['full_name']) ?> (<?= htmlspecialchars($provider['username']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="amount">
                            Amount
                        </label>
                        <input type="number" step="0.01" name="amount" id="amount" 
                               class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="payment_date">
                            Payment Date
                        </label>
                        <input type="date" name="payment_date" id="payment_date" 
                               class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="period_start">
                            Period Start
                        </label>
                        <input type="date" name="period_start" id="period_start" 
                               class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="period_end">
                            Period End
                        </label>
                        <input type="date" name="period_end" id="period_end" 
                               class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                            Description
                        </label>
                        <textarea name="description" id="description" 
                                  class="shadow border rounded w-full py-2 px-3 text-gray-700" rows="3"></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="button" onclick="closeAddPayrollModal()" 
                                class="bg-gray-500 text-white px-4 py-2 rounded-lg mr-2 hover:bg-gray-600">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Add Payroll
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddPayrollModal() {
            const modal = document.getElementById('addPayrollModal');
            const content = document.getElementById('modalContent');
            modal.classList.remove('hidden');
            setTimeout(() => {
                content.classList.remove('opacity-0', 'translate-y-4');
            }, 10);
        }

        function closeAddPayrollModal() {
            const modal = document.getElementById('addPayrollModal');
            const content = document.getElementById('modalContent');
            content.classList.add('opacity-0', 'translate-y-4');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function updatePayrollStatus(payrollId, status) {
            if (confirm('Are you sure you want to update this payroll status?')) {
                fetch('actions/update_payroll_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `payroll_id=${payrollId}&status=${status}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error updating payroll status: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating the payroll status');
                });
            }
        }
    </script>
</body>
</html>