<?php
require_once 'includes/functions.php';
require_once 'config/session.php';
requireLogin();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $medicine_name = $_POST['medicine_name'] ?? '';
    $quantity = $_POST['quantity'] ?? 1;
    $prescription = $_FILES['prescription'] ?? null;
    
    $result = placeOrder($_SESSION['user_id'], $full_name, $phone, $address, $medicine_name, $quantity, $prescription);
    
    if ($result['success']) {
        $message = "Order placed successfully! Order ID: " . $result['order_id'];
        $messageType = 'success';
    } else {
        $message = $result['message'];
        $messageType = 'error';
    }
}

$user = getCurrentUser($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - MediQuick</title>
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
        .btn-primary { background: #0077b6; color: white; padding: 0.7rem 1.5rem; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; }
        .order-wrapper { display: grid; grid-template-columns: 1.5fr 0.8fr; gap: 2rem; margin: 2rem 0; }
        .order-form-card { background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.8rem; border: 2px solid #e2e8f0; border-radius: 10px; font-family: inherit; }
        .order-info { background: linear-gradient(135deg, #e6f4ff 0%, #d4eaff 100%); padding: 2rem; border-radius: 20px; text-align: center; }
        .success { background: #dcfce7; color: #166534; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; }
        .error { background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; }
        .footer { background: #0f2c3d; color: white; padding: 2rem 0; margin-top: 3rem; text-align: center; }
        @media (max-width: 768px) { .order-wrapper { grid-template-columns: 1fr; } .nav-links { display: none; } }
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
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <h1 style="margin: 2rem 0 1rem;">Place Your Order</h1>
        
        <?php if ($message): ?>
            <div class="<?php echo $messageType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="order-wrapper">
            <div class="order-form-card">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Delivery Address *</label>
                        <textarea name="address" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Medicine Name *</label>
                        <input type="text" name="medicine_name" required>
                    </div>
                    <div class="form-group">
                        <label>Quantity *</label>
                        <input type="number" name="quantity" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>Upload Prescription (optional)</label>
                        <input type="file" name="prescription" accept="image/*,.pdf">
                    </div>
                    <button type="submit" class="btn-primary">Place Order <i class="fas fa-arrow-right"></i></button>
                </form>
            </div>
            <div class="order-info">
                <i class="fas fa-shield-alt" style="font-size: 3rem; color: #0077b6;"></i>
                <h3>Secure & Safe</h3>
                <p>Your prescription is safe and encrypted. Our pharmacist will verify before dispatch.</p>
                <hr style="margin: 1rem 0;">
                <i class="fas fa-truck" style="font-size: 2rem;"></i>
                <p><strong>Free delivery</strong> on orders above ₹499</p>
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