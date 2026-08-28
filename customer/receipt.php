<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    exit('Unauthorized access');
}

$order_id = $_GET['order_id'];

// Fetch order details
$stmt = $pdo->prepare("
    SELECT 
        o.*,
        s.service_name,
        s.provider_id,
        u.full_name as provider_name,
        c.full_name as customer_name,
        e.status as payment_status,
        e.earning_date as payment_date
    FROM orders o
    LEFT JOIN services s ON o.service_id = s.service_id
    LEFT JOIN users u ON s.provider_id = u.user_id
    LEFT JOIN users c ON o.customer_id = c.user_id
    LEFT JOIN earnings e ON o.order_id = e.order_id
    WHERE o.order_id = ? AND (o.customer_id = ? OR s.provider_id = ?)
");
$stmt->execute([$order_id, $_SESSION['user_id'], $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order || $order['payment_status'] !== 'paid') {
    exit('Receipt not available');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt - #<?php echo str_pad($order['order_id'], 8, '0', STR_PAD_LEFT); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body { 
            font-family: 'Inter', sans-serif; 
            line-height: 1.6; 
            padding: 40px 20px;
            background: linear-gradient(135deg, #f6f9fc 0%, #eef2f7 100%);
            color: #1a1f36;
            min-height: 100vh;
            margin: 0;
        }
        .receipt { 
            max-width: 800px; 
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .header { 
            text-align: center; 
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f2f5;
            animation: fadeIn 0.6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .header h1 {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
            font-size: 32px;
            font-weight: 700;
        }
        .header p {
            color: #64748b;
            margin: 10px 0 0;
            font-size: 18px;
        }
        .details { 
            margin-bottom: 40px;
            background: #f8fafc;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            animation: fadeIn 0.8s ease-out;
        }
        .row { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .row:hover {
            background: rgba(255, 255, 255, 0.8);
            transform: translateX(5px);
        }
        .row span:first-child {
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .row span:last-child {
            color: #1e293b;
            font-weight: 600;
        }
        .total { 
            font-weight: bold;
            border-top: 2px solid #2563eb;
            padding-top: 20px;
            margin-top: 20px;
            border-bottom: none;
            background: linear-gradient(to right, #f8fafc, #fff);
        }
        .total span:last-child {
            color: #2563eb;
            font-size: 1.3em;
        }
        .thank-you {
            text-align: center;
            margin-top: 40px;
            color: #64748b;
            font-style: italic;
            animation: fadeIn 1s ease-out;
        }
        .print-btn {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }
        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
        }
        .print-btn i {
            margin-right: 8px;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .receipt {
                box-shadow: none;
                padding: 20px;
                animation: none;
            }
            .no-print { 
                display: none; 
            }
            .row:hover {
                transform: none;
                background: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>Payment Receipt</h1>
            <p>Jasain Platform</p>
        </div>

        <div class="details">
            <div class="row">
                <span><i class="fas fa-receipt"></i> Receipt No:</span>
                <span>#<?php echo str_pad($order['order_id'], 8, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div class="row">
                <span><i class="fas fa-calendar"></i> Date:</span>
                <span><?php echo date('d M Y H:i', strtotime($order['payment_date'])); ?></span>
            </div>
            <div class="row">
                <span><i class="fas fa-user"></i> Customer:</span>
                <span><?php echo htmlspecialchars($order['customer_name']); ?></span>
            </div>
            <div class="row">
                <span><i class="fas fa-user-tie"></i> Provider:</span>
                <span><?php echo htmlspecialchars($order['provider_name']); ?></span>
            </div>
            <div class="row">
                <span><i class="fas fa-concierge-bell"></i> Service:</span>
                <span><?php echo htmlspecialchars($order['service_name']); ?></span>
            </div>
            <div class="row">
                <span><i class="fas fa-clock"></i> Service Date:</span>
                <span><?php echo date('d M Y', strtotime($order['service_date'])); ?></span>
            </div>
            <div class="row total">
                <span><i class="fas fa-money-bill-wave"></i> Total Amount:</span>
                <span>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span>
            </div>
        </div>

        <div class="thank-you">
            <p>Thank you for using our service!</p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <a href="dashboard.php" class="print-btn" style="background: linear-gradient(135deg, #64748b, #475569); margin-right: 10px;">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <button class="print-btn" onclick="window.print()">
            <i class="fas fa-print"></i> Print Receipt
        </button>
    </div>
</body>
</html>