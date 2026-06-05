<?php
require_once 'config/database.php';

echo "<h2>🏥 Database Repair Tool</h2>";

$queries = [
    "ALTER TABLE items ADD COLUMN IF NOT EXISTS barcode VARCHAR(100) AFTER item_name",
    "ALTER TABLE items ADD COLUMN IF NOT EXISTS location VARCHAR(100) AFTER supplier",
    "ALTER TABLE items ADD COLUMN IF NOT EXISTS sku VARCHAR(50) AFTER barcode"
];

$success = true;
foreach ($queries as $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>✅ Success: " . htmlspecialchars($sql) . "</p>";
    } else {
        // Some versions of MySQL don't support ADD COLUMN IF NOT EXISTS, so we handle the "Duplicate column" error
        if (mysqli_errno($conn) == 1060) {
            echo "<p style='color:blue;'>ℹ️ Already Exists: Column skipped.</p>";
        } else {
            echo "<p style='color:red;'>❌ Error: " . mysqli_error($conn) . "</p>";
            $success = false;
        }
    }
}

if ($success) {
    echo "<h3>🎉 Database updated successfully!</h3>";
    echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>";
} else {
    echo "<h3>⚠️ There were some issues. Please check the errors above.</h3>";
}
?>
