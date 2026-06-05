<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// Only admin can manage users
if ($_SESSION['role'] != 'admin') {
    echo "<p style='color:red;padding:20px;'>Access denied. Admins only.</p>";
    exit();
}

$success = '';
$error = '';

// Handle add user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, full_name, role)
            VALUES ('$username', '$password', '$full_name', '$role')";
    if (mysqli_query($conn, $sql)) {
        $success = "User added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    }
    header('Location: users.php');
    exit();
}

// Handle password reset
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_password'])) {
    $user_id = $_POST['user_id'];
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password = '$new_pass' WHERE id = $user_id";
    if (mysqli_query($conn, $sql)) {
        $success = "Password reset successfully!";
    } else {
        $error = "Error resetting password: " . mysqli_error($conn);
    }
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Hospital Inventory</title>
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
        <a href="users.php">Users</a>
    </div>

    <div style="display:flex; gap:30px; flex-wrap:wrap;">
        <!-- Add User Form -->
        <div style="flex:1; background:white; padding:20px; border-radius:8px;">
            <h3>➕ Add New User</h3>

            <?php if($success): ?>
                <div style="background:#d4edda;color:#155724;padding:10px;margin-bottom:15px;border-radius:5px;"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div style="background:#f8d7da;color:#721c24;padding:10px;margin-bottom:15px;border-radius:5px;"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" required style="width:100%;padding:10px;">
                </div>
                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" required style="width:100%;padding:10px;">
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" id="addUserPassword" required style="width:100%;padding:10px;">
                    <div style="margin-top: 5px;">
                        <input type="checkbox" id="showAddPass" onclick="toggleAddPass()">
                        <label for="showAddPass" style="display: inline; font-size: 13px; color: #666; cursor: pointer;">Show Password</label>
                    </div>
                </div>
                <script>
                function toggleAddPass() {
                    var x = document.getElementById("addUserPassword");
                    x.type = x.type === "password" ? "text" : "password";
                }
                </script>
                <div class="form-group">
                    <label>Role *</label>
                    <select name="role" required style="width:100%;padding:10px;">
                        <option value="viewer">Viewer (read only)</option>
                        <option value="store_manager">Store Manager</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" name="add_user" class="btn btn-success">Add User</button>
            </form>

            <hr style="margin: 25px 0; border: 0; border-top: 1px solid #eee;">

            <!-- Reset Password Form -->
            <div id="reset-section">
                <h3>🔑 Reset User Password</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Select User</label>
                        <select name="user_id" id="reset_user_id" required style="width:100%;padding:10px;">
                            <option value="">-- Select User --</option>
                            <?php
                            mysqli_data_seek($users, 0); // Reset pointer
                            while($u = mysqli_fetch_assoc($users)):
                            ?>
                                <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['full_name']); ?> (<?php echo htmlspecialchars($u['username']); ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" id="resetUserPassword" required placeholder="Enter new password" style="width:100%;padding:10px;">
                        <div style="margin-top: 5px;">
                            <input type="checkbox" id="showResetPass" onclick="toggleResetPass()">
                            <label for="showResetPass" style="display: inline; font-size: 13px; color: #666; cursor: pointer;">Show Password</label>
                        </div>
                    </div>
                    <script>
                    function toggleResetPass() {
                        var x = document.getElementById("resetUserPassword");
                        x.type = x.type === "password" ? "text" : "password";
                    }
                    </script>
                    <button type="submit" name="reset_password" class="btn btn-warning">Reset Password</button>
                </form>
            </div>
        </div>

        <!-- Users List -->
        <div style="flex:2; background:white; padding:20px; border-radius:8px;">
            <h3>👥 System Users</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    mysqli_data_seek($users, 0); // Reset pointer again for table
                    while($user = mysqli_fetch_assoc($users)):
                    ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo ucfirst(str_replace('_',' ',$user['role'])); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                        <td>
                            <button class="btn btn-warning" onclick="document.getElementById('reset_user_id').value='<?php echo $user['id']; ?>'; document.getElementById('reset-section').scrollIntoView();" style="padding: 5px 10px; font-size: 12px;">Reset Pass</button>
                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                                <a href="users.php?delete=<?php echo $user['id']; ?>"
                                   class="btn btn-danger"
                                   onclick="return confirm('Delete this user?')" style="padding: 5px 10px; font-size: 12px;">Delete</a>
                            <?php else: ?>
                                <span style="color:#999;font-size:12px;">You</span>
                            <?php endif; ?>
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

