<?php require_once 'config/session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - MediQuick</title>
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
        .page-section { padding: 3rem 0; min-height: 60vh; }
        .page-section h1 { font-size: 2.5rem; margin-bottom: 1.5rem; color: #0077b6; }
        .stats { display: flex; justify-content: space-around; margin: 2rem 0; text-align: center; flex-wrap: wrap; gap: 2rem; }
        .stats div h3 { font-size: 2rem; color: #0077b6; }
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
        <h1>About MediQuick</h1>
        <p style="margin-bottom: 1rem;">Founded with a mission to bridge healthcare accessibility, MediQuick is India's fastest-growing digital pharmacy platform. We partner with verified local pharmacies and leverage AI-driven logistics to ensure you get essential medicines when you need them.</p>
        <p style="margin-bottom: 1rem;">Our team of healthcare experts and tech innovators work round the clock to maintain quality standards and seamless customer experience.</p>
        <div class="stats">
            <div><h3>500+</h3><p>Partner Pharmacies</p></div>
            <div><h3>50k+</h3><p>Happy Customers</p></div>
            <div><h3>99%</h3><p>On-Time Delivery</p></div>
        </div>
    </main>

    <footer class="footer">
        <div class="container"><p>&copy; 2025 MediQuick. All rights reserved.</p></div>
    </footer>
</body>
</html>