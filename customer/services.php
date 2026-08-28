<?php
session_start();

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../user/login.php');
    exit();
}

require_once '../includes/config.php';

// Fetch all categories
$stmt = $pdo->prepare("SELECT * FROM service_categories ORDER BY category_name");
$stmt->execute();
$categories = $stmt->fetchAll();

// Get selected category and search query
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : 'all';
$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';

// Prepare the services query based on filters
$servicesQuery = "
    SELECT s.*, u.username as provider_name, sc.category_name 
    FROM services s
    JOIN users u ON s.provider_id = u.user_id
    JOIN service_categories sc ON s.category_id = sc.category_id
    WHERE 1=1
";

$queryParams = [];

if ($selectedCategory != 'all') {
    $servicesQuery .= " AND s.category_id = :category_id";
    $queryParams[':category_id'] = $selectedCategory;
}

if ($searchQuery) {
    $servicesQuery .= " AND (s.service_name LIKE :search OR s.description LIKE :search)";
    $queryParams[':search'] = "%$searchQuery%";
}

// Modified ORDER BY clause to handle cases where is_featured might not exist yet
$servicesQuery .= " ORDER BY s.created_at DESC LIMIT 12";

// Execute the query
$stmt = $pdo->prepare($servicesQuery);
$stmt->execute($queryParams);
$services = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Customer Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-blue-50 min-h-screen">
    <?php include 'components/sidebar.php'; ?>
    
    <div class="ml-64 min-h-screen">
        <?php include 'components/header.php'; ?>
        
        <main class="p-8">
            <div class="max-w-7xl mx-auto">
                <!-- Search and Filter Section -->
                <div class="mb-12" data-aos="fade-up">
                    <form action="" method="GET" class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                        <div class="flex gap-4">
                            <div class="flex-1">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>" 
                                       placeholder="Search services..." 
                                       class="w-full px-6 py-4 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-lg transition-all duration-200 hover:border-blue-300">
                            </div>
                            <div class="w-72">
                                <select name="category" 
                                        class="w-full px-6 py-4 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-lg appearance-none bg-white transition-all duration-200 hover:border-blue-300">
                                    <option value="all">All Categories</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['category_id']; ?>" 
                                                <?php echo $selectedCategory == $category['category_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['category_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" 
                                    class="px-8 py-4 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg font-semibold min-w-[160px]">
                                <i class="fas fa-search mr-2"></i> Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Services Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php foreach ($services as $service): ?>
                        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden group hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1" 
                             data-aos="fade-up">
                            <?php if (isset($service['image_url']) && !empty($service['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($service['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($service['service_name']); ?>"
                                     class="w-full h-56 object-cover transform group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-56 bg-gradient-to-br from-blue-50 to-indigo-50 flex items-center justify-center group-hover:from-blue-100 group-hover:to-indigo-100 transition-all duration-300">
                                    <i class="fas fa-briefcase text-blue-400 text-5xl group-hover:scale-110 transition-transform duration-300"></i>
                                </div>
                            <?php endif; ?>
                            <div class="p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <span class="px-4 py-2 bg-blue-50 text-blue-600 rounded-full text-sm font-semibold">
                                        <?php echo htmlspecialchars($service['category_name']); ?>
                                    </span>
                                    <?php if (isset($service['is_featured']) && $service['is_featured']): ?>
                                        <span class="px-4 py-2 bg-yellow-50 text-yellow-600 rounded-full text-sm font-semibold">
                                            <i class="fas fa-star mr-1"></i> Featured
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-blue-600 transition-colors">
                                    <?php echo htmlspecialchars($service['service_name']); ?>
                                </h3>
                                <p class="text-gray-600 mb-6 line-clamp-2">
                                    <?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?>
                                </p>
                                <div class="flex items-center justify-between mt-6 pt-6 border-t border-gray-100">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-user text-blue-500"></i>
                                        </div>
                                        <span class="text-gray-600 font-medium"><?php echo htmlspecialchars($service['provider_name']); ?></span>
                                    </div>
                                    <span class="text-xl font-bold text-blue-600">
                                        Rp <?php echo number_format($service['price'], 0, ',', '.'); ?>
                                    </span>
                                </div>
                                <a href="service_detail.php?id=<?php echo $service['service_id']; ?>" 
                                   class="mt-6 block px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors text-center font-semibold group-hover:shadow-lg">
                                    View Details
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (empty($services)): ?>
                    <div class="text-center py-16 bg-white rounded-3xl shadow-lg border border-gray-100">
                        <i class="fas fa-search text-blue-200 text-6xl mb-6"></i>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">No services found</h3>
                        <p class="text-gray-600 text-lg">Try adjusting your search or filter criteria</p>
                    </div>
                <?php endif; ?>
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