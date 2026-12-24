<?php
include 'db_connection.php';

$tables = ['turfs', 'halls', 'gaming_zones', 'libraries'];
$messages = [];

foreach ($tables as $table) {
    // Check if column exists
    $check_sql = "SHOW COLUMNS FROM $table LIKE 'status'";
    $result = $conn->query($check_sql);

    if ($result && $result->num_rows == 0) {
        // Column doesn't exist, add it
        $sql = "ALTER TABLE $table ADD COLUMN status VARCHAR(20) DEFAULT 'Active'";
        if ($conn->query($sql) === TRUE) {
            $messages[] = "Added 'status' column to table '$table'.";
        } else {
            $messages[] = "Error adding column to '$table': " . $conn->error;
        }
    } else {
        $messages[] = "'status' column already exists in '$table'.";
    }
}

foreach ($messages as $msg) {
    echo $msg . "\n";
}
?>