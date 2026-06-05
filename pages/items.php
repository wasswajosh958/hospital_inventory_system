<?php
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM items WHERE id = $id");
    header('Location: items.php');
    exit();
}

// Search functionality
$search = '';
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $items_query = "SELECT i.*, d.department_name
                    FROM items i
                    LEFT JOIN departments d ON i.department_id = d.id
                    WHERE i.item_name LIKE '%$search%'
                    OR i.category LIKE '%$search%'
                    OR i.supplier LIKE '%$search%'
                    OR i.barcode LIKE '%$search%'
                    ORDER BY i.id DESC";
} else {
    $items_query = "SELECT i.*, d.department_name
                    FROM items i
                    LEFT JOIN departments d ON i.department_id = d.id
                    ORDER BY i.id DESC";
}
$items = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items - Hospital Inventory</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>🏥 Hospital Inventory System</h1>
            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?> (<?php echo $_SESSION['role']; ?>)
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

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
            <h2>Inventory Items</h2>
            <a href="add_item.php" class="btn btn-success">+ Add New Item</a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="" style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <div style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Search by item name, category, barcode or supplier..."
                       value="<?php echo htmlspecialchars($search); ?>" style="flex: 1; padding: 10px;">
                <button type="submit" class="btn">🔍 Search</button>
                <?php if($search): ?>
                    <a href="items.php" class="btn">Clear</a>
                <?php endif; ?>
            </div>
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Barcode</th>
                    <th>Category</th>
                    <th>Department</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Reorder Level</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($items)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['item_name']; ?></td>
                    <td><?php echo $row['barcode']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['department_name']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['unit']; ?></td>
                    <td><?php echo $row['reorder_level']; ?></td>
                    <td><?php echo $row['expiry_date']; ?></td>
                    <td>
                        <?php
                        $today = date('Y-m-d');
                        if($row['expiry_date'] && $row['expiry_date'] < $today): ?>
                            <span style="color: red; font-weight: bold;">Expired!</span>
                        <?php elseif($row['quantity'] <= $row['reorder_level']): ?>
                            <span style="color: orange; font-weight: bold;">Low Stock!</span>
                        <?php else: ?>
                            <span style="color: green;">OK</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit_item.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                        <a href="items.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

