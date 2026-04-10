<?php
require_once '../includes/functions.php';
require_once '../config/session.php';
requireAdmin();

$users = getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - MediQuick Admin</title>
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
        .role-badge { padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.8rem; background: #dbeafe; color: #1e40af; }
        @media (max-width: 768px) { .sidebar { width: 100%; height: auto; position: relative; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2><i class="fas fa-capsules"></i> Admin Panel</h2>
        <a href="dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
        <a href="manage-orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="manage-users.php" class="active"><i class="fas fa-users"></i> Users</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    
    <div class="main-content">
        <h1 style="margin-bottom: 2rem;">Manage Users</h1>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Registered Date</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                        <td><span class="role-badge"><?php echo ucfirst($user['role']); ?></span></td>
                        <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>