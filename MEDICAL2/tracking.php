<?php
require_once 'includes/functions.php';
require_once 'config/session.php';

$orderDetails = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? '';
    $orderDetails = getOrderStatusWithDetails($order_id);
    
    if (!$orderDetails) {
        $error = 'Order not found. Please check your Order ID.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - MediQuick</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f9fbfd; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 1rem 0; }
        .nav-flex { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.5rem; font-weight: 700; color: #0077b6; text-decoration: none; }
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a { text-decoration: none; color: #2c3e50; }
        .tracking-card { background: white; max-width: 600px; margin: 2rem auto; padding: 2rem; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .tracking-input { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .tracking-input input { flex: 1; padding: 0.8rem; border: 2px solid #e2e8f0; border-radius: 10px; }
        .btn-primary { background: #0077b6; color: white; padding: 0.8rem 1.5rem; border: none; border-radius: 10px; cursor: pointer; }
        .status-badge { display: inline-block; padding: 0.3rem 1rem; border-radius: 50px; font-weight: 600; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-processing { background: #dbeafe; color: #1e40af; }
        .status-out_for_delivery { background: #fed7aa; color: #9a3412; }
        .status-delivered { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center; }
        .demo-orders { margin-top: 1rem; padding: 1rem; background: #f1f5f9; border-radius: 10px; font-size: 0.9rem; text-align: center; }
        .footer { background: #0f2c3d; color: white; padding: 2rem 0; margin-top: 3rem; text-align: center; }
        @media (max-width: 768px) { .tracking-input { flex-direction: column; } .nav-links { display: none; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-flex">
            <a href="index.php" class="logo"><i class="fas fa-capsules"></i> MediQuick</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="order.php">Order</a></li>
                <li><a href="tracking.php">Tracking</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <h1 style="text-align: center; margin: 2rem 0;">Track Your Order</h1>
        
        <div class="tracking-card">
            <form method="POST" action="">
                <div class="tracking-input">
                    <input type="text" name="order_id" placeholder="Enter Order ID (e.g., ORD1001)" required>
                    <button type="submit" class="btn-primary">Track Order <i class="fas fa-search"></i></button>
                </div>
            </form>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($orderDetails): ?>
                <div style="margin-top: 1rem;">
                    <h3>Order Details</h3>
                    <p><strong>Order ID:</strong> <?php echo htmlspecialchars($orderDetails['order_id']); ?></p>
                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($orderDetails['full_name']); ?></p>
                    <p><strong>Medicine:</strong> <?php echo htmlspecialchars($orderDetails['medicine_name']); ?> (x<?php echo $orderDetails['quantity']; ?>)</p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($orderDetails['address']); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-<?php echo str_replace('_', '', $orderDetails['status']); ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $orderDetails['status'])); ?>
                        </span>
                    </p>
                    <p><strong>Order Date:</strong> <?php echo date('d M Y, h:i A', strtotime($orderDetails['order_date'])); ?></p>
                    <?php if ($orderDetails['estimated_delivery']): ?>
                        <p><strong>Estimated Delivery:</strong> <?php echo date('d M Y, h:i A', strtotime($orderDetails['estimated_delivery'])); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="demo-orders">
                <i class="fas fa-info-circle"></i> Demo Orders: 
                <strong>ORD1001</strong> (Processing) | 
                <strong>ORD1002</strong> (Out for Delivery) | 
                <strong>ORD1003</strong> (Delivered)
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 MediQuick. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>