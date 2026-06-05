<?php
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$report_type = isset($_GET['report']) ? $_GET['report'] : 'stock_levels';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Hospital Inventory</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        @media print {
            .no-print {
                display: none;
            }
            .print-only {
                display: block;
            }
            .dashboard-container {
                margin: 0;
                padding: 0;
            }
        }
        .print-only {
            display: none;
        }
        .report-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #667eea;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header no-print">
            <h1>🏥 Hospital Inventory System</h1>
            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <div class="nav no-print">
            <a href="../dashboard.php">Dashboard</a>
            <a href="items.php">Items</a>
            <a href="stock_in.php">Stock In</a>
            <a href="stock_out.php">Stock Out</a>
            <a href="transactions.php">Transactions</a>
            <a href="departments.php">Departments</a>
            <a href="reports.php">Reports</a>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="users.php">Users</a>
            <?php endif; ?>
        </div>

        <div class="print-only">
            <h1 style="text-align: center;">🏥 Hospital Inventory System</h1>
            <h3 style="text-align: center;">Inventory Report</h3>
            <p style="text-align: center;">Generated on: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>

        <div class="no-print" style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3>Generate Report</h3>
            <form method="GET" action="" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Report Type</label>
                    <select name="report" style="padding: 8px;">
                        <option value="stock_levels" <?php echo ($report_type == 'stock_levels') ? 'selected' : ''; ?>>Stock Levels Report</option>
                        <option value="transactions" <?php echo ($report_type == 'transactions') ? 'selected' : ''; ?>>Transaction History Report</option>
                        <option value="expiring" <?php echo ($report_type == 'expiring') ? 'selected' : ''; ?>>Expiring Items Report</option>
                        <option value="low_stock" <?php echo ($report_type == 'low_stock') ? 'selected' : ''; ?>>Low Stock Report</option>
                        <option value="department_consumption" <?php echo ($report_type == 'department_consumption') ? 'selected' : ''; ?>>Department Consumption Report</option>
                    </select>
                </div>

                <?php if($report_type == 'transactions' || $report_type == 'department_consumption'): ?>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Start Date</label>
                    <input type="date" name="start_date" value="<?php echo $start_date; ?>">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>End Date</label>
                    <input type="date" name="end_date" value="<?php echo $end_date; ?>">
                </div>
                <?php endif; ?>

                <button type="submit" class="btn">Generate Report</button>
                <button type="button" class="btn btn-success" onclick="window.print()">Print / Save as PDF</button>
            </form>
        </div>

        <div class="report-header">
            <h2>
                <?php
                    switch($report_type) {
                        case 'stock_levels': echo '📊 Current Stock Levels Report'; break;
                        case 'transactions': echo '📋 Transaction History Report'; break;
                        case 'expiring': echo '📅 Expiring Items Report'; break;
                        case 'low_stock': echo '⚠️ Low Stock Report'; break;
                        case 'department_consumption': echo '🏥 Department Consumption Report'; break;
                        default: echo 'Stock Levels Report';
                    }
                ?>
            </h2>
            <?php if($report_type == 'transactions' || $report_type == 'department_consumption'): ?>
                <p>Period: <?php echo date('F j, Y', strtotime($start_date)); ?> to <?php echo date('F j, Y', strtotime($end_date)); ?></p>
            <?php endif; ?>
        </div>

        <?php if($report_type == 'stock_levels'): ?>
            <?php
            $items = mysqli_query($conn, "SELECT i.*, d.department_name
                FROM items i
                LEFT JOIN departments d ON i.department_id = d.id
                ORDER BY i.item_name");
            ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Department</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                        <th>Reorder Level</th>
                        <th>Expiry Date</th>
                        <th>Supplier</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($items)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo $row['unit']; ?></td>
                        <td><?php echo $row['reorder_level']; ?></td>
                        <td><?php echo $row['expiry_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['supplier']); ?></td>
                        <td>
                            <?php if($row['quantity'] <= $row['reorder_level']): ?>
                                <span style="color: red;">Low Stock</span>
                            <?php elseif($row['expiry_date'] && $row['expiry_date'] < date('Y-m-d')): ?>
                                <span style="color: red;">Expired</span>
                            <?php else: ?>
                                <span style="color: green;">OK</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if($report_type == 'low_stock'): ?>
            <?php
            $items = mysqli_query($conn, "SELECT i.*, d.department_name
                FROM items i
                LEFT JOIN departments d ON i.department_id = d.id
                WHERE i.quantity <= i.reorder_level
                ORDER BY i.quantity ASC");
            ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Department</th>
                        <th>Current Quantity</th>
                        <th>Reorder Level</th>
                        <th>Shortage</th>
                        <th>Unit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($items)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo $row['reorder_level']; ?></td>
                        <td><?php echo max(0, $row['reorder_level'] - $row['quantity']); ?></td>
                        <td><?php echo $row['unit']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if($report_type == 'expiring'): ?>
            <?php
            $items = mysqli_query($conn, "SELECT i.*, d.department_name,
                DATEDIFF(i.expiry_date, CURDATE()) as days_left
                FROM items i
                LEFT JOIN departments d ON i.department_id = d.id
                WHERE i.expiry_date IS NOT NULL
                ORDER BY i.expiry_date ASC");
            ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Department</th>
                        <th>Expiry Date</th>
                        <th>Days Left</th>
                        <th>Status</th>
                        <th>Action Needed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($items)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                        <td><?php echo $row['expiry_date']; ?></td>
                        <td>
                            <?php
                            if($row['expiry_date'] < date('Y-m-d')) {
                                echo "Expired";
                            } else {
                                echo $row['days_left'] . " days";
                            }
                            ?>
                        </td>
                        <td>
                            <?php if($row['expiry_date'] < date('Y-m-d')): ?>
                                <span style="color: red;">EXPIRED</span>
                            <?php elseif($row['days_left'] <= 30): ?>
                                <span style="color: orange;">Expiring Soon</span>
                            <?php else: ?>
                                <span style="color: green;">OK</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['expiry_date'] < date('Y-m-d')): ?>
                                Remove from inventory
                            <?php elseif($row['days_left'] <= 30): ?>
                                Use first / Markdown
                            <?php else: ?>
                                Normal use
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if($report_type == 'transactions'): ?>
            <?php
            $transactions = mysqli_query($conn, "SELECT t.*, i.item_name, u.full_name, d.department_name
                FROM transactions t
                JOIN items i ON t.item_id = i.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN departments d ON t.department_issued_to = d.id
                WHERE DATE(t.transaction_date) BETWEEN '$start_date' AND '$end_date'
                ORDER BY t.transaction_date DESC");
            ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Department</th>
                        <th>Note</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($transactions)): ?>
                    <tr>
                        <td><?php echo $row['transaction_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td><?php echo strtoupper($row['transaction_type']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo htmlspecialchars($row['department_name'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($row['note']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if($report_type == 'department_consumption'): ?>
            <?php
            $consumption = mysqli_query($conn, "SELECT d.department_name,
                COUNT(t.id) as transaction_count,
                SUM(t.quantity) as total_consumed
                FROM transactions t
                JOIN departments d ON t.department_issued_to = d.id
                WHERE t.transaction_type = 'out'
                AND DATE(t.transaction_date) BETWEEN '$start_date' AND '$end_date'
                GROUP BY d.id
                ORDER BY total_consumed DESC");
            ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Number of Issues</th>
                        <th>Total Items Consumed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($consumption)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                        <td><?php echo $row['transaction_count']; ?></td>
                        <td><?php echo $row['total_consumed']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="no-print" style="margin-top: 20px; text-align: center; color: #666;">
            <small>Generated on: <?php echo date('Y-m-d H:i:s'); ?></small>
        </div>
    </div>
</body>
</html>

