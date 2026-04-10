<?php require_once 'config/session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>How It Works - MediQuick</title>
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
        .steps { display: flex; flex-wrap: wrap; gap: 2rem; justify-content: center; margin: 2rem 0; }
        .step { text-align: center; flex: 1; min-width: 200px; background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .step-num { width: 50px; height: 50px; background: #0077b6; color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-weight: bold; font-size: 1.2rem; }
        .page-section { padding: 3rem 0; min-height: 60vh; }
        .page-section h1 { font-size: 2.5rem; margin-bottom: 1.5rem; color: #0077b6; text-align: center; }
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
        <h1>How It Works</h1>
        <div class="steps">
            <div class="step"><div class="step-num">1</div><h3>Search Medicine</h3><p>Find your required medicine by name or category.</p></div>
            <div class="step"><div class="step-num">2</div><h3>Upload Prescription</h3><p>Upload prescription for scheduled drugs.</p></div>
            <div class="step"><div class="step-num">3</div><h3>Place Order & Pay</h3><p>Secure payment via card/UPI/cod.</p></div>
            <div class="step"><div class="step-num">4</div><h3>Real-time Tracking</h3><p>Live map tracking until delivery.</p></div>
        </div>
    </main>

    <footer class="footer">
        <div class="container"><p>&copy; 2025 MediQuick. All rights reserved.</p></div>
    </footer>
</body>
</html>