<?php
require_once '../includes/functions.php';
require_once '../config/session.php';
requireAdmin();

$stats = getDashboardStats();
$recent_orders = getAllOrders();
$recent_orders = array_slice($recent_orders, 0, 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MediQuick</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }
        .sidebar { width: 260px; background: #0f2c3d; color: white; position: fixed; height: 100%; padding: 2rem 1rem; }
        .sidebar h2 { margin-bottom: 2rem; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 0.8rem 1rem; margin: 0.5rem 0; border-radius: 10px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #0077b6; }
        .main-content { margin-left: 260px; padding: 2rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-card h3 { color: #64748b; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .stat-card .number { font-size: 2rem; font-weight: 700; color: #0077b6; }
        .table-container { background: white; border-radius: 15px; padding: 1.5rem; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-weight: 600; }
        .status-badge { padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.8rem; font-weight: 500; display: inline-block; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-processing { background: #dbeafe; color: #1e40af; }
        .status-out_for_delivery { background: #fed7aa; color: #9a3412; }
        .status-delivered { background: #dcfce7; color: #166534; }
        @media (max-width: 768px) { .sidebar { width: 100%; height: auto; position: relative; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2><i class="fas fa-capsules"></i> MediQuick Admin</h2>
        <a href="dashboard.php" class="active"><i class="fas fa-dashboard"></i> Dashboard</a>
        <a href="manage-orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="manage-users.php"><i class="fas fa-users"></i> Users</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    
    <div class="main-content">
        <h1 style="margin-bottom: 2rem;">Dashboard Overview</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Orders</h3>
                <div class="number"><?php echo $stats['total_orders']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Users</h3>
                <div class="number"><?php echo $stats['total_users']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Pending Orders</h3>
                <div class="number"><?php echo $stats['pending_orders']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Revenue</h3>
                <div class="number">₹<?php echo number_format($stats['total_revenue']); ?></div>
            </div>
        </div>
        
        <div class="table-container">
            <h3 style="margin-bottom: 1rem;">Recent Orders</h3>
            <table>
                <thead>
                    <tr><th>Order ID</th><th>Customer</th><th>Medicine</th><th>Amount</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                        <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['medicine_name']); ?></td>
                        <td>₹<?php echo htmlspecialchars($order['total_amount'] ?? '0'); ?></td>
                        <td><span class="status-badge status-<?php echo str_replace('_', '', $order['status']); ?>"><?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?></span></td>
                        <td><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>