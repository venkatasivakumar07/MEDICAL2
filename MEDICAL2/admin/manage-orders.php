<?php
require_once '../includes/functions.php';
require_once '../config/session.php';
requireAdmin();

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $notes = $_POST['notes'] ?? '';
    updateOrderStatus($order_id, $status, $notes);
    $message = "Order status updated successfully!";
}

$orders = getAllOrders();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - MediQuick Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }
        .sidebar { width: 260px; background: #0f2c3d; color: white; position: fixed; height: 100%; padding: 2rem 1rem; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 0.8rem 1rem; margin: 0.5rem 0; border-radius: 10px; }
        .sidebar a:hover, .sidebar a.active { background: #0077b6; }
        .main-content { margin-left: 260px; padding: 2rem; }
        .table-container { background: white; border-radius: 15px; padding: 1.5rem; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        select, button { padding: 0.5rem; border-radius: 8px; border: 1px solid #e2e8f0; }
        .btn-primary { background: #0077b6; color: white; border: none; padding: 0.5rem 1rem; cursor: pointer; }
        .success { background: #dcfce7; color: #166534; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; }
        @media (max-width: 768px) { .sidebar { width: 100%; height: auto; position: relative; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2><i class="fas fa-capsules"></i> Admin Panel</h2>
        <a href="dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
        <a href="manage-orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="manage-users.php"><i class="fas fa-users"></i> Users</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    
    <div class="main-content">
        <h1 style="margin-bottom: 2rem;">Manage Orders</h1>
        
        <?php if (isset($message)): ?>
            <div class="success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th><th>Customer</th><th>Phone</th><th>Medicine</th><th>Quantity</th><th>Status</th><th>Order Date</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                        <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['phone']); ?></td>
                        <td><?php echo htmlspecialchars($order['medicine_name']); ?></td>
                        <td><?php echo $order['quantity']; ?></td>
                        <td>
                            <form method="POST" style="display: flex; gap: 0.5rem;">
                                <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                <select name="status">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="out_for_delivery" <?php echo $order['status'] == 'out_for_delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <input type="text" name="notes" placeholder="Notes" style="width: 150px;">
                                <button type="submit" name="update_status" class="btn-primary">Update</button>
                            </form>
                        </td>
                        <td><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                        <td><a href="../tracking.php?order_id=<?php echo $order['order_id']; ?>" target="_blank">View</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>