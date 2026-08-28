<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../user/login.php');
    exit();
}

// Get service ID from URL
$service_id = isset($_GET['service_id']) ? $_GET['service_id'] : 0;

// Fetch service details
$stmt = $pdo->prepare("
    SELECT 
        s.*,
        u.full_name as provider_name,
        u.email as provider_email
    FROM services s
    LEFT JOIN users u ON s.provider_id = u.user_id
    WHERE s.service_id = ? AND s.status = 'available'
");
$stmt->execute([$service_id]);
$service = $stmt->fetch();

// If service not found or unavailable, redirect
if (!$service) {
    header('Location: ../services/list.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_date = $_POST['service_date'];
    $notes = $_POST['notes'];
    $total_amount = $service['price'];

    try {
        $stmt = $pdo->prepare("
            INSERT INTO orders (
                customer_id, 
                service_id, 
                service_date, 
                total_amount, 
                notes, 
                status
            ) VALUES (?, ?, ?, ?, ?, 'pending')
        ");
        
        $stmt->execute([
            $_SESSION['user_id'],
            $service_id,
            $service_date,
            $total_amount,
            $notes
        ]);

        header('Location: ../customer/orders.php?success=1');
        exit();
    } catch (PDOException $e) {
        $error = "An error occurred while processing your booking.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Service - <?php echo htmlspecialchars($service['service_name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding-top: 5rem;
            color: #1e293b;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .booking-form {
            background: white;
            padding: 2.5rem;
            border-radius: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .service-info {
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .service-info h1 {
            font-size: 1.8rem;
            color: #1e293b;
            margin-bottom: 1rem;
        }

        .service-info p {
            color: #64748b;
            line-height: 1.6;
        }

        .provider-info {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 1rem;
            margin-top: 1rem;
        }

        .provider-info i {
            font-size: 1.2rem;
            color: #2563eb;
            margin-right: 0.8rem;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 500;
            color: #1e293b;
            font-size: 0.95rem;
        }

        input[type="date"],
        textarea {
            width: 100%;
            padding: 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.8rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8fafc;
        }

        input[type="date"]:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        textarea {
            height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        .price-summary {
            background: #f8fafc;
            padding: 2rem;
            border-radius: 1rem;
            margin: 2.5rem 0;
            border: 1.5px solid #e2e8f0;
        }

        .price-summary h3 {
            color: #1e293b;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .total-price {
            font-size: 1.8rem;
            font-weight: 600;
            color: #2563eb;
        }

        .submit-btn {
            background: #2563eb;
            color: white;
            padding: 1.2rem;
            border: none;
            border-radius: 1rem;
            font-size: 1.1rem;
            font-weight: 500;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.1);
        }

        .submit-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(37, 99, 235, 0.15);
        }

        .error-message {
            background: #fef2f2;
            color: #dc2626;
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid #fee2e2;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .error-message i {
            font-size: 1.2rem;
        }

        .flex {
            display: flex;
        }

        .items-center {
            align-items: center;
        }

        .justify-between {
            justify-content: space-between;
        }

        .text-gray-600 {
            color: #64748b;
        }

        .font-semibold {
            font-weight: 600;
        }

        .mb-2 {
            margin-bottom: 0.5rem;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .mr-2 {
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <?php include '../components/header.php'; ?>

    <div class="container">
        <div class="booking-form">
            <div class="service-info">
                <h1 class="text-2xl font-bold mb-2"><?php echo htmlspecialchars($service['service_name']); ?></h1>
                <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($service['description']); ?></p>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-user mr-2"></i>
                    <span>Provider: <?php echo htmlspecialchars($service['provider_name']); ?></span>
                </div>
            </div>

            <?php if (isset($error)): ?>
                <div class="error-message">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="service_date">Service Date</label>
                    <input type="date" id="service_date" name="service_date" 
                           min="<?php echo date('Y-m-d'); ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="notes">Notes (Optional)</label>
                    <textarea id="notes" name="notes" 
                              placeholder="Add any special requirements or notes for the service provider"></textarea>
                </div>

                <div class="price-summary">
                    <h3 class="font-semibold mb-2">Price Summary</h3>
                    <div class="flex justify-between items-center">
                        <span>Service Fee</span>
                        <span class="total-price">Rp <?php echo number_format($service['price'], 0, ',', '.'); ?></span>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    Confirm Booking
                </button>
            </form>
        </div>
    </div>

    <script>
        // Set minimum date to today
        document.getElementById('service_date').min = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>