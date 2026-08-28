<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

// Include database configuration
require_once '../includes/config.php';

// Set items per page
$itemsPerPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $itemsPerPage;

// Get recent user registrations
$stmtUsers = $pdo->query("SELECT 'user' as type, full_name, created_at, username, email, role 
    FROM users 
    ORDER BY created_at DESC");
$recentUsers = $stmtUsers->fetchAll();

// Get recent orders
$stmtOrders = $pdo->query("SELECT 'order' as type, o.order_date, u.full_name, s.service_name, 
    s.price, o.status, sc.category_name
    FROM orders o 
    JOIN users u ON o.customer_id = u.user_id 
    JOIN services s ON o.service_id = s.service_id 
    JOIN service_categories sc ON s.category_id = sc.category_id
    ORDER BY o.order_date DESC");
$recentOrders = $stmtOrders->fetchAll();

// Get recent services
$stmtServices = $pdo->query("SELECT 'service' as type, s.service_name, s.created_at, 
    s.price, s.status, sc.category_name, u.full_name as provider_name
    FROM services s
    JOIN service_categories sc ON s.category_id = sc.category_id
    JOIN users u ON s.provider_id = u.user_id
    ORDER BY s.created_at DESC");
$recentServices = $stmtServices->fetchAll();

// Combine and sort all activities by date
$allActivities = array_merge($recentUsers, $recentOrders, $recentServices);

// Group and sort activities
usort($allActivities, function($a, $b) {
    // First, group by type
    if ($a['type'] !== $b['type']) {
        return strcmp($a['type'], $b['type']);
    }
    
    // Then sort by role/status
    $aStatus = $a['type'] === 'user' ? $a['role'] : 
              ($a['type'] === 'order' ? $a['status'] : $a['status']);
    $bStatus = $b['type'] === 'user' ? $b['role'] : 
              ($b['type'] === 'order' ? $b['status'] : $b['status']);
    
    if ($aStatus !== $bStatus) {
        return strcmp($aStatus, $bStatus);
    }
    
    // Finally, sort by name
    $aName = $a['type'] === 'user' ? $a['full_name'] : 
            ($a['type'] === 'order' ? $a['service_name'] : $a['service_name']);
    $bName = $b['type'] === 'user' ? $b['full_name'] : 
            ($b['type'] === 'order' ? $b['service_name'] : $b['service_name']);
    
    return strcmp($aName, $bName);
});

// Add group headers to the table
$currentType = '';
$currentStatus = '';

// Calculate total pages
$totalItems = count($allActivities);
$totalPages = ceil($totalItems / $itemsPerPage);

// Get current page items
$currentPageItems = array_slice($allActivities, $offset, $itemsPerPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Activities - Jasain Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Add animation library -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hover-scale {
            transition: transform 0.2s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.02);
        }

        .activity-row {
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

        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64">
        <?php include 'components/header.php'; ?>
        
        <main class="p-8">
            <div class="mb-8 fade-in">
                <h1 class="text-3xl font-bold text-gray-800">All Activities</h1>
                <p class="text-gray-600 mt-1">Detailed view of all platform activities</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-100 hover-scale transition-all duration-300">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status/Role</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <!-- In the table body section, add group headers -->
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php 
                            foreach ($currentPageItems as $index => $activity): 
                                $type = $activity['type'];
                                $status = $activity['type'] === 'user' ? $activity['role'] : 
                                         ($activity['type'] === 'order' ? $activity['status'] : $activity['status']);
                                
                                // Show group header when type or status changes
                                if ($type !== $currentType || $status !== $currentStatus):
                                    $currentType = $type;
                                    $currentStatus = $status;
                            ?>
                                <tr class="bg-gray-50">
                                    <td colspan="5" class="px-6 py-3">
                                        <div class="flex items-center space-x-2">
                                            <span class="font-semibold text-gray-700 capitalize"><?php echo $type; ?></span>
                                            <span class="text-gray-400">›</span>
                                            <span class="font-medium text-gray-600 capitalize"><?php echo $status; ?></span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                                <tr class="hover:bg-gray-50 activity-row" style="animation-delay: <?php echo $index * 0.1; ?>s">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="p-2 <?php 
                                                echo $activity['type'] === 'user' ? 'bg-blue-100' : 
                                                    ($activity['type'] === 'order' ? 'bg-green-100' : 'bg-purple-100'); 
                                                ?> rounded-full mr-2">
                                                <i class="fas <?php 
                                                    echo $activity['type'] === 'user' ? 'fa-user-plus text-blue-600' : 
                                                        ($activity['type'] === 'order' ? 'fa-shopping-bag text-green-600' : 'fa-cog text-purple-600'); 
                                                ?> text-sm"></i>
                                            </div>
                                            <span class="text-sm text-gray-900 capitalize"><?php echo $activity['type']; ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">
                                            <?php
                                            if ($activity['type'] === 'user') {
                                                echo htmlspecialchars($activity['full_name']) . 
                                                     " <span class='text-gray-500'>(" . htmlspecialchars($activity['email']) . ")</span>";
                                            } elseif ($activity['type'] === 'order') {
                                                echo htmlspecialchars($activity['service_name']) . 
                                                     " <span class='text-gray-500'>by " . htmlspecialchars($activity['full_name']) . "</span>";
                                            } else {
                                                echo htmlspecialchars($activity['service_name']) . 
                                                     " <span class='text-gray-500'>by " . htmlspecialchars($activity['provider_name']) . "</span>";
                                            }
                                            ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">
                                            <?php echo isset($activity['category_name']) ? htmlspecialchars($activity['category_name']) : '-'; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full shadow-sm <?php 
                                            if ($activity['type'] === 'user') {
                                                echo 'bg-blue-100 text-blue-800 border border-blue-200';
                                            } elseif ($activity['type'] === 'order') {
                                                echo 'bg-yellow-100 text-yellow-800 border border-yellow-200';
                                            } else {
                                                echo $activity['status'] === 'available' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200';
                                            }
                                        ?>">
                                            <div class="shimmer"></div>
                                            <?php 
                                            echo $activity['type'] === 'user' ? htmlspecialchars($activity['role']) : 
                                                 ($activity['type'] === 'order' ? htmlspecialchars($activity['status']) : 
                                                 htmlspecialchars($activity['status'])); 
                                            ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php
                                        $date = isset($activity['created_at']) ? $activity['created_at'] : $activity['order_date'];
                                        echo date('M d, Y H:i', strtotime($date));
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="bg-white px-6 py-4 flex items-center justify-between border-t border-gray-200">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 hover-scale">
                                <i class="fas fa-chevron-left mr-2"></i> Previous
                            </a>
                        <?php endif; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="?page=<?php echo $page + 1; ?>" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 hover-scale">
                                Next <i class="fas fa-chevron-right ml-2"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Showing <span class="font-medium"><?php echo $offset + 1; ?></span> to 
                                <span class="font-medium"><?php echo min($offset + $itemsPerPage, $totalItems); ?></span> of 
                                <span class="font-medium"><?php echo $totalItems; ?></span> results
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-lg shadow-sm -space-x-px" aria-label="Pagination">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <a href="?page=<?php echo $i; ?>" 
                                       class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium hover:bg-gray-50 hover-scale transition-all duration-200 <?php 
                                       echo $i === $page ? 'bg-blue-50 text-blue-600 border-blue-300 z-10' : 'text-gray-700'; 
                                       echo $i === 1 ? ' rounded-l-lg' : '';
                                       echo $i === $totalPages ? ' rounded-r-lg' : '';
                                       ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>
                            </nav>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>