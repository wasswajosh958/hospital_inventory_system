<?php
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: items.php');
    exit();
}

$id = $_GET['id'];
$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY department_name");

// Get item data
$item_query = mysqli_query($conn, "SELECT * FROM items WHERE id = $id");
$item = mysqli_fetch_assoc($item_query);

if (!$item) {
    header('Location: items.php');
    exit();
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $barcode = mysqli_real_escape_string($conn, $_POST['barcode']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $department_id = $_POST['department_id'];
    $unit = mysqli_real_escape_string($conn, $_POST['unit']);
    $reorder_level = $_POST['reorder_level'];
    $expiry_date = $_POST['expiry_date'];
    $supplier = mysqli_real_escape_string($conn, $_POST['supplier']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $sql = "UPDATE items SET
            item_name = '$item_name',
            barcode = '$barcode',
            category = '$category',
            department_id = '$department_id',
            unit = '$unit',
            reorder_level = '$reorder_level',
            expiry_date = '$expiry_date',
            supplier = '$supplier',
            location = '$location'
            WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        $success = "Item updated successfully!";
        // Refresh data
        $item_query = mysqli_query($conn, "SELECT * FROM items WHERE id = $id");
        $item = mysqli_fetch_assoc($item_query);
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - Hospital Inventory</title>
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

        <h2>Edit Item</h2>

        <?php if($success): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 5px;"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 5px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="" style="background: white; padding: 20px; border-radius: 8px;">
            <div class="form-group">
                <label>Item Name *</label>
                <input type="text" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required style="width: 100%; padding: 10px;">
            </div>

            <div class="form-group">
                <label>Barcode / SKU</label>
                <input type="text" name="barcode" value="<?php echo htmlspecialchars($item['barcode'] ?? ''); ?>" style="width:100%;padding:10px;">
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" value="<?php echo htmlspecialchars($item['category']); ?>" style="width: 100%; padding: 10px;">
            </div>

            <div class="form-group">
                <label>Department *</label>
                <select name="department_id" required style="width: 100%; padding: 10px;">
                    <option value="">Select Department</option>
                    <?php while($dept = mysqli_fetch_assoc($departments)): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo ($dept['id'] == $item['department_id']) ? 'selected' : ''; ?>>
                            <?php echo $dept['department_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Unit</label>
                <select name="unit" style="width: 100%; padding: 10px;">
                    <option value="piece" <?php echo ($item['unit'] == 'piece') ? 'selected' : ''; ?>>Piece</option>
                    <option value="bottle" <?php echo ($item['unit'] == 'bottle') ? 'selected' : ''; ?>>Bottle</option>
                    <option value="box" <?php echo ($item['unit'] == 'box') ? 'selected' : ''; ?>>Box</option>
                    <option value="vial" <?php echo ($item['unit'] == 'vial') ? 'selected' : ''; ?>>Vial</option>
                    <option value="tablet" <?php echo ($item['unit'] == 'tablet') ? 'selected' : ''; ?>>Tablet</option>
                    <option value="kg" <?php echo ($item['unit'] == 'kg') ? 'selected' : ''; ?>>KG</option>
                    <option value="liter" <?php echo ($item['unit'] == 'liter') ? 'selected' : ''; ?>>Liter</option>
                </select>
            </div>

            <div class="form-group">
                <label>Reorder Level</label>
                <input type="number" name="reorder_level" value="<?php echo $item['reorder_level']; ?>" style="width: 100%; padding: 10px;">
            </div>

            <div class="form-group">
                <label>Expiry Date</label>
                <input type="date" name="expiry_date" value="<?php echo $item['expiry_date']; ?>" style="width: 100%; padding: 10px;">
            </div>

            <div class="form-group">
                <label>Supplier</label>
                <input type="text" name="supplier" value="<?php echo htmlspecialchars($item['supplier']); ?>" style="width: 100%; padding: 10px;">
            </div>

            <div class="form-group">
                <label>Storage Location (e.g. Shelf A2)</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($item['location'] ?? ''); ?>" style="width:100%;padding:10px;">
            </div>

            <div class="form-group">
                <label>Current Quantity</label>
                <input type="text" value="<?php echo $item['quantity']; ?>" disabled style="width: 100%; padding: 10px; background: #f0f0f0;">
                <small>Quantity can only be changed via Stock In/Out</small>
            </div>

            <button type="submit" class="btn btn-success">Update Item</button>
            <a href="items.php" class="btn">Cancel</a>
        </form>
    </div>
</body>
</html>

