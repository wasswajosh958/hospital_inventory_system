<?php
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// Get filter parameters
$filter_type = isset($_GET['type']) ? $_GET['type'] : '';
$filter_item = isset($_GET['item_id']) ? $_GET['item_id'] : '';

// Build query
$query = "SELECT t.*, i.item_name, u.full_name, d.department_name
          FROM transactions t
          JOIN items i ON t.item_id = i.id
          JOIN users u ON t.user_id = u.id
          LEFT JOIN departments d ON t.department_issued_to = d.id";

$where = [];
if ($filter_type) {
    $where[] = "t.transaction_type = '$filter_type'";
}
if ($filter_item) {
    $where[] = "t.item_id = '$filter_item'";
}
if (count($where) > 0) {
    $query .= " WHERE " . implode(" AND ", $where);
}

$query .= " ORDER BY t.transaction_date DESC";
$transactions = mysqli_query($conn, $query);

// Get items for filter dropdown
$items = mysqli_query($conn, "SELECT id, item_name FROM items ORDER BY item_name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - Hospital Inventory</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>🏥 Hospital Inventory System</h1>
            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <div class="nav">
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

        <h2>📋 Transaction History</h2>

        <!-- Filter Form -->
        <form method="GET" action="" style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <div style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Transaction Type</label>
                    <select name="type" style="padding: 8px;">
                        <option value="">All</option>
                        <option value="in" <?php echo ($filter_type == 'in') ? 'selected' : ''; ?>>Stock In</option>
                        <option value="out" <?php echo ($filter_type == 'out') ? 'selected' : ''; ?>>Stock Out</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label>Item</label>
                    <select name="item_id" style="padding: 8px;">
                        <option value="">All Items</option>
                        <?php while($item = mysqli_fetch_assoc($items)): ?>
                            <option value="<?php echo $item['id']; ?>" <?php echo ($filter_item == $item['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($item['item_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit" class="btn">Filter</button>
                <a href="transactions.php" class="btn">Clear</a>
            </div>
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Item</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Department (if issued)</th>
                    <th>Note</th>
                    <th>Recorded By</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($transactions) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($transactions)): ?>
                        <tr>
                            <td><?php echo $row['transaction_date']; ?></td>
                            <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                            <td>
                                <?php if($row['transaction_type'] == 'in'): ?>
                                    <span style="color: green; font-weight: bold;">📦 STOCK IN</span>
                                <?php else: ?>
                                    <span style="color: orange; font-weight: bold;">📤 STOCK OUT</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['transaction_type'] == 'in'): ?>
                                    +<?php echo $row['quantity']; ?>
                                <?php else: ?>
                                    -<?php echo $row['quantity']; ?>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['department_name'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['note']); ?></td>
                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No transactions found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

