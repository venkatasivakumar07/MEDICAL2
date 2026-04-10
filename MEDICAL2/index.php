<?php
require_once 'includes/functions.php';
require_once 'config/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediQuick - Medicine Delivery</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f9fbfd; color: #1a2c3e; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
        
        /* Navbar */
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 1rem 0; position: sticky; top: 0; z-index: 100; }
        .nav-flex { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo { font-size: 1.5rem; font-weight: 700; color: #0077b6; text-decoration: none; }
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a { text-decoration: none; color: #2c3e50; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: #0077b6; }
        .btn { display: inline-block; padding: 0.7rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-primary { background: #0077b6; color: white; }
        .btn-primary:hover { background: #005f8c; transform: translateY(-2px); }
        .btn-outline { border: 2px solid #0077b6; color: #0077b6; }
        .btn-outline:hover { background: #0077b6; color: white; }
        
        /* Hero Section */
        .hero { background: linear-gradient(135deg, #e6f4ff 0%, #d4eaff 100%); padding: 4rem 0; }
        .hero-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; }
        .hero-content h1 { font-size: 3rem; margin-bottom: 1rem; color: #0b3b5f; }
        .hero-buttons { display: flex; gap: 1rem; margin-top: 1.5rem; }
        
        /* Cards */
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin: 3rem 0; }
        .card { background: white; padding: 2rem; border-radius: 20px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: 0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .card-icon { font-size: 2.5rem; color: #0077b6; margin-bottom: 1rem; }
        .section-title { text-align: center; font-size: 2rem; margin: 2rem 0; color: #0b3b5f; }
        
        /* Footer */
        .footer { background: #0f2c3d; color: white; padding: 3rem 0 1rem; margin-top: 3rem; }
        .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; }
        .social-icons i { font-size: 1.5rem; margin-right: 1rem; cursor: pointer; }
        .footer-bottom { text-align: center; padding-top: 2rem; margin-top: 2rem; border-top: 1px solid #2c4b5e; }
        
        @media (max-width: 768px) {
            .hero-grid { grid-template-columns: 1fr; text-align: center; }
            .hero-buttons { justify-content: center; }
            .nav-links { display: none; }
        }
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
                    <li><span style="color:#0077b6;">Welcome, <?php echo $_SESSION['user_name']; ?></span></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn btn-primary" style="padding: 0.4rem 1rem;">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-content">
                    <h1>Your Health, Our Priority <i class="fas fa-heartbeat"></i></h1>
                    <p>Prescription medicines, OTC drugs, and healthcare essentials delivered in minutes. Safe, fast, and contactless.</p>
                    <div class="hero-buttons">
                        <a href="order.php" class="btn btn-primary">Order Now</a>
                        <a href="how-it-works.php" class="btn btn-outline">How It Works</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="https://placehold.co/600x400/DFF6FF/2C3E50?text=Medicine+Delivery" alt="Medicine Delivery" style="width: 100%;">
                </div>
            </div>
        </section>

        <section class="container">
            <h2 class="section-title">Why Choose MediQuick?</h2>
            <div class="cards-grid">
                <div class="card"><i class="fas fa-shipping-fast card-icon"></i><h3>Express Delivery</h3><p>30-min delivery across city zones.</p></div>
                <div class="card"><i class="fas fa-shield-alt card-icon"></i><h3>100% Genuine</h3><p>Certified medicines from licensed pharmacies.</p></div>
                <div class="card"><i class="fas fa-prescription-bottle card-icon"></i><h3>Prescription Support</h3><p>Upload prescription, we verify & deliver.</p></div>
                <div class="card"><i class="fas fa-clock card-icon"></i><h3>24/7 Service</h3><p>Emergency deliveries anytime.</p></div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div><h3>MediQuick</h3><p>Fast, reliable medicine delivery at your doorstep.</p></div>
                <div><h4>Quick Links</h4><ul style="list-style:none;"><li><a href="index.php" style="color:white;">Home</a></li><li><a href="order.php" style="color:white;">Order Now</a></li></ul></div>
                <div><h4>Contact</h4><p><i class="fas fa-phone"></i> +91 98765 43210</p><p><i class="fas fa-envelope"></i> care@mediquick.com</p></div>
                <div><h4>Follow Us</h4><div class="social-icons"><i class="fab fa-facebook"></i> <i class="fab fa-twitter"></i> <i class="fab fa-instagram"></i></div></div>
            </div>
            <div class="footer-bottom"><p>&copy; 2025 MediQuick. All rights reserved.</p></div>
        </div>
    </footer>
</body>
</html>