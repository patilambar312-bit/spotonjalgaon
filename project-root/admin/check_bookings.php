<?php
require_once __DIR__ . '/../config/db.php';

$result = mysqli_query($conn, "SHOW TABLES LIKE 'bookings'");
if (mysqli_num_rows($result) > 0) {
    echo "Table 'bookings' exists.\n";
    $columns = mysqli_query($conn, "SHOW COLUMNS FROM bookings");
    while ($row = mysqli_fetch_assoc($columns)) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Table 'bookings' does not exist.";
}
?>