<?php
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// Handle add department
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_department'])) {
    $dept_name = mysqli_real_escape_string($conn, $_POST['department_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO departments (department_name, description) VALUES ('$dept_name', '$description')";
    mysqli_query($conn, $sql);
    header('Location: departments.php');
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM departments WHERE id = $id");
    header('Location: departments.php');
    exit();
}

$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY department_name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments - Hospital Inventory</title>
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

        <div style="display: flex; gap: 30px; flex-wrap: wrap;">
            <!-- Add Department Form -->
            <div style="flex: 1; background: white; padding: 20px; border-radius: 8px;">
                <h3>➕ Add New Department</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Department Name *</label>
                        <input type="text" name="department_name" required style="width: 100%; padding: 10px;">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3" style="width: 100%; padding: 10px;"></textarea>
                    </div>
                    <button type="submit" name="add_department" class="btn btn-success">Add Department</button>
                </form>
            </div>

            <!-- Departments List -->
            <div style="flex: 2; background: white; padding: 20px; border-radius: 8px;">
                <h3>📋 Hospital Departments</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Department Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($dept = mysqli_fetch_assoc($departments)): ?>
                        <tr>
                            <td><?php echo $dept['id']; ?></td>
                            <td><?php echo htmlspecialchars($dept['department_name']); ?></td>
                            <td><?php echo htmlspecialchars($dept['description']); ?></td>
                            <td>
                                <a href="departments.php?delete=<?php echo $dept['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this department?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

