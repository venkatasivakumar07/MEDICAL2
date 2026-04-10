<?php require_once 'config/session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - MediQuick</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f9fbfd; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 1rem 0; }
        .nav-flex { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo { font-size: 1.5rem; font-weight: 700; color: #0077b6; text-decoration: none; }
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a { text-decoration: none; color: #2c3e50; font-weight: 500; }
        .nav-links a:hover { color: #0077b6; }
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin: 2rem 0; }
        .card { background: white; padding: 2rem; border-radius: 20px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .card-icon { font-size: 2.5rem; color: #0077b6; margin-bottom: 1rem; }
        .page-section { padding: 3rem 0; min-height: 60vh; }
        .page-section h1 { font-size: 2.5rem; margin-bottom: 1.5rem; color: #0077b6; }
        .footer { background: #0f2c3d; color: white; padding: 2rem 0; margin-top: 3rem; text-align: center; }
        @media (max-width: 768px) { .nav-links { display: none; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-flex">
            <a href="index.php" class="logo"><i class="fas fa-capsules"></i> MediQuick</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="how-it-works.php">How It Works</a></li>
                <li><a href="order.php">Order</a></li>
                <li><a href="tracking.php">Tracking</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container page-section">
        <h1>Our Services</h1>
        <div class="cards-grid">
            <div class="card"><i class="fas fa-pills card-icon"></i><h3>Prescription Medicines</h3><p>Order with prescription, free home delivery.</p></div>
            <div class="card"><i class="fas fa-hand-holding-medical card-icon"></i><h3>Healthcare Products</h3><p>Vitamins, masks, sanitizers, medical devices.</p></div>
            <div class="card"><i class="fas fa-chart-line card-icon"></i><h3>Subscription Refills</h3><p>Auto-refill for chronic medications.</p></div>
            <div class="card"><i class="fas fa-truck-medical card-icon"></i><h3>Emergency Delivery</h3><p>Priority dispatch for urgent needs.</p></div>
        </div>
    </main>

    <footer class="footer">
        <div class="container"><p>&copy; 2025 MediQuick. All rights reserved.</p></div>
    </footer>
</body>
</html>