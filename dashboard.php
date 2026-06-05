<?php
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Get statistics
$total_items = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items"))['count'];
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items WHERE quantity <= reorder_level"))['count'];

// Get expiring items (within 30 days)
$expiring_soon = mysqli_query($conn, "SELECT COUNT(*) as count FROM items WHERE expiry_date IS NOT NULL AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) AND expiry_date >= CURDATE()");
$expiring_count = mysqli_fetch_assoc($expiring_soon)['count'];

// Get expired items
$expired = mysqli_query($conn, "SELECT COUNT(*) as count FROM items WHERE expiry_date IS NOT NULL AND expiry_date < CURDATE()");
$expired_count = mysqli_fetch_assoc($expired)['count'];

$total_departments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM departments"))['count'];

// Get expiring items list
$expiring_items = mysqli_query($conn, "SELECT i.*, d.department_name
    FROM items i
    LEFT JOIN departments d ON i.department_id = d.id
    WHERE i.expiry_date IS NOT NULL
    AND i.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
    ORDER BY i.expiry_date ASC LIMIT 10");

// Get low stock items list
$low_stock_items = mysqli_query($conn, "SELECT i.*, d.department_name
    FROM items i
    LEFT JOIN departments d ON i.department_id = d.id
    WHERE i.quantity <= i.reorder_level
    ORDER BY i.quantity ASC LIMIT 10");

$recent_transactions = mysqli_query($conn, "SELECT t.*, i.item_name, u.full_name
    FROM transactions t 
    JOIN items i ON t.item_id = i.id 
    JOIN users u ON t.user_id = u.id 
    ORDER BY t.transaction_date DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hospital Inventory</title>
    <link rel="stylesheet" href="css/style.css">
    
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>🏥 Hospital Inventory System</h1>
            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?> (<?php echo $_SESSION['role']; ?>)
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
        
        <div class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="pages/items.php">Items</a>
            <a href="pages/stock_in.php">Stock In</a>
            <a href="pages/stock_out.php">Stock Out</a>
            <a href="pages/transactions.php">Transactions</a>
            <a href="pages/departments.php">Departments</a>
            <a href="pages/reports.php">Reports</a>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="pages/users.php">Users</a>
            <?php endif; ?>
        </div>

        <!-- Alert Banners -->
        <?php if($low_stock > 0): ?>
            <div style="background: #fff3cd; color: #856404; padding: 12px; margin-bottom: 15px; border-radius: 5px; border-left: 4px solid #ffc107;">
                ⚠️ <strong>Low Stock Alert:</strong> <?php echo $low_stock; ?> item(s) are running low. Please reorder soon.
            </div>
        <?php endif; ?>

        <?php if($expired_count > 0): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 12px; margin-bottom: 15px; border-radius: 5px; border-left: 4px solid #dc3545;">
                🚨 <strong>Expired Items Alert:</strong> <?php echo $expired_count; ?> item(s) have expired and need to be removed from inventory.
            </div>
        <?php endif; ?>

        <?php if($expiring_count > 0): ?>
            <div style="background: #d1ecf1; color: #0c5460; padding: 12px; margin-bottom: 15px; border-radius: 5px; border-left: 4px solid #17a2b8;">
                📅 <strong>Expiring Soon:</strong> <?php echo $expiring_count; ?> item(s) will expire within 30 days.
            </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_items; ?></div>
                <div>Total Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #e53e3e;"><?php echo $low_stock; ?></div>
                <div>Low Stock Alerts</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #ed8936;"><?php echo $expiring_count; ?></div>
                <div>Expiring Soon (30 days)</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #e53e3e;"><?php echo $expired_count; ?></div>
                <div>Expired Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_departments; ?></div>
                <div>Departments</div>
            </div>
        </div>

        <!-- Low Stock Items Table -->
        <?php if(mysqli_num_rows($low_stock_items) > 0): ?>
        <h3>⚠️ Low Stock Items (Need Reorder)</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Department</th>
                    <th>Current Stock</th>
                    <th>Reorder Level</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($low_stock_items)): ?>
                <tr>
                    <td><?php echo $row['item_name']; ?></td>
                    <td><?php echo $row['department_name']; ?></td>
                    <td><?php echo $row['quantity']; ?> <?php echo $row['unit']; ?></td>
                    <td><?php echo $row['reorder_level']; ?></td>
                    <td><span style="color: red; font-weight: bold;">CRITICAL</span></td>
                    <td><a href="pages/stock_in.php" class="btn btn-success">Restock</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <!-- Expiring Items Table -->
        <?php if(mysqli_num_rows($expiring_items) > 0): ?>
        <h3>📅 Items Expiring Soon</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Department</th>
                    <th>Expiry Date</th>
                    <th>Days Left</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($expiring_items)):
                    $days_left = ceil((strtotime($row['expiry_date']) - time()) / 86400);
                ?>
                <tr>
                    <td><?php echo $row['item_name']; ?></td>
                    <td><?php echo $row['department_name']; ?></td>
                    <td><?php echo $row['expiry_date']; ?></td>
                    <td><?php echo $days_left; ?> days</td>
                    <td>
                        <?php if($days_left <= 7): ?>
                            <span style="color: red; font-weight: bold;">URGENT</span>
                        <?php elseif($days_left <= 30): ?>
                            <span style="color: orange;">Warning</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <h3>Recent Transactions</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Item</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>User</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($recent_transactions)): ?>
                <tr>
                    <td><?php echo $row['transaction_date']; ?></td>
                    <td><?php echo $row['item_name']; ?></td>
                    <td><?php echo strtoupper($row['transaction_type']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['note']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
