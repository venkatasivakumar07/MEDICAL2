<?php
require_once 'includes/functions.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $msg = $_POST['message'] ?? '';
    
    if (saveContactMessage($name, $email, $msg)) {
        $message = 'Thank you for contacting us! We will get back to you soon.';
        $messageType = 'success';
    } else {
        $message = 'Failed to send message. Please try again.';
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - MediQuick</title>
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
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin: 2rem 0; }
        .contact-info { background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .contact-form { background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 1.2rem; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.8rem; border: 2px solid #e2e8f0; border-radius: 10px; font-family: inherit; }
        .btn-primary { background: #0077b6; color: white; padding: 0.8rem 1.5rem; border: none; border-radius: 10px; cursor: pointer; width: 100%; font-weight: 600; }
        .contact-info i { width: 30px; color: #0077b6; }
        .contact-info p { margin: 1rem 0; }
        .success { background: #dcfce7; color: #166534; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; }
        .error { background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; }
        .footer { background: #0f2c3d; color: white; padding: 2rem 0; margin-top: 3rem; text-align: center; }
        @media (max-width: 768px) { .contact-grid { grid-template-columns: 1fr; } .nav-links { display: none; } }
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
                <li><a href="contact.php">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <h1 style="margin: 2rem 0 1rem;">Contact Us</h1>
        
        <?php if ($message): ?>
            <div class="<?php echo $messageType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="contact-grid">
            <div class="contact-info">
                <h3><i class="fas fa-map-marker-alt"></i> Our Location</h3>
                <p>123, Health Avenue, MG Road, Bangalore - 560001</p>
                
                <h3><i class="fas fa-phone"></i> Phone</h3>
                <p>+91 80 1234 5678</p>
                
                <h3><i class="fas fa-envelope"></i> Email</h3>
                <p>care@mediquick.com</p>
                
                <h3><i class="fas fa-clock"></i> Support Hours</h3>
                <p>24/7 Customer Support</p>
                
                <div style="margin-top: 2rem;">
                    <i class="fab fa-facebook" style="font-size: 2rem; margin-right: 1rem; cursor: pointer;"></i>
                    <i class="fab fa-twitter" style="font-size: 2rem; margin-right: 1rem; cursor: pointer;"></i>
                    <i class="fab fa-instagram" style="font-size: 2rem; cursor: pointer;"></i>
                </div>
            </div>
            
            <div class="contact-form">
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Send Message <i class="fas fa-paper-plane"></i></button>
                </form>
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