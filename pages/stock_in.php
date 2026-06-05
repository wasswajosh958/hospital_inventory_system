<?php
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// Get items for dropdown
$items = mysqli_query($conn, "SELECT id, item_name FROM items ORDER BY item_name");

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];
    $note = mysqli_real_escape_string($conn, $_POST['note']);
    $user_id = $_SESSION['user_id'];

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Update item quantity
        mysqli_query($conn, "UPDATE items SET quantity = quantity + $quantity WHERE id = $item_id");

        // Record transaction
        $sql = "INSERT INTO transactions (item_id, transaction_type, quantity, note, user_id)
                VALUES ('$item_id', 'in', '$quantity', '$note', '$user_id')";
        mysqli_query($conn, $sql);

        mysqli_commit($conn);
        $success = "Stock added successfully!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock In - Hospital Inventory</title>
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

        <h2>📦 Receive Stock (Stock In)</h2>

        <?php if($success): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 5px;"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 5px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="" style="background: white; padding: 20px; border-radius: 8px; max-width: 600px;">
            <div class="form-group">
                <label>Select Item *</label>
                <select name="item_id" required style="width: 100%; padding: 10px;">
                    <option value="">-- Select Item --</option>
                    <?php while($item = mysqli_fetch_assoc($items)): ?>
                        <option value="<?php echo $item['id']; ?>"><?php echo htmlspecialchars($item['item_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Quantity Received *</label>
                <input type="number" name="quantity" required min="1" style="width: 100%; padding: 10px;">
            </div>

            <div class="form-group">
                <label>Note (e.g., Supplier name, Invoice number)</label>
                <textarea name="note" rows="3" style="width: 100%; padding: 10px;"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Add Stock</button>
            <a href="../dashboard.php" class="btn">Cancel</a>
        </form>

        <br>
        <h3>Recent Stock In Transactions</h3>
        <?php
        $recent = mysqli_query($conn, "SELECT t.*, i.item_name, u.full_name
            FROM transactions t
            JOIN items i ON t.item_id = i.id
            JOIN users u ON t.user_id = u.id
            WHERE t.transaction_type = 'in'
            ORDER BY t.transaction_date DESC LIMIT 10");
        ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Note</th>
                    <th>Recorded By</th>
                </tr>
            </thead>
            <tbody>
                <?php if($recent): while($row = mysqli_fetch_assoc($recent)): ?>
                <tr>
                    <td><?php echo $row['transaction_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                    <td>+<?php echo $row['quantity']; ?></td>
                    <td><?php echo htmlspecialchars($row['note']); ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

