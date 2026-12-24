<?php
session_start();

// $conn = mysqli_connect(
// "sql306.infinityfree.com",
// "if0_41388507",
// "YOUR_VPANEL_PASSWORD",
// "if0_41388507_spoton"
require_once __DIR__ . '/../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Enforce Login
    if (!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
        echo "<script>alert('Please login to book a spot!'); window.location.href='../login/login.php';</script>";
        exit;
    }

    $spot_id = intval($_POST['spot_id']);
    $spot_type = $_POST['spot_type'];
    // $owner_email = $_POST['owner_email']; // No longer needed for linkage, but maybe for notification?

    // Use session data for customer details
    $customer_id = $_SESSION['customer_id'];
    $customer_name = $_SESSION['customer_name'];

    $booking_date = mysqli_real_escape_string($conn, $_POST['booking_date']);
    $booking_time = mysqli_real_escape_string($conn, $_POST['booking_time']);

    // Basic Validation
    if (empty($booking_date) || empty($booking_time)) {
        echo "<script>alert('Please select date and time.'); window.history.back();</script>";
        exit;
    }

    // Fetch owner_id from the spot table
    $table_map = [
        'turfs' => 'turfs',
        'libraries' => 'libraries',
        'halls' => 'halls',
        'gaming_zones' => 'gaming_zones'
    ];

    // Handle singular/plural mismatch if any (e.g. 'turf' vs 'turfs')
    // The form sends 'turfs', 'libraries' etc usually. Let's assume table names match or map them.
    // In turf.php: openBookingModal('...', 'turfs', ...) -> passed as spot_type

    $table = $table_map[$spot_type] ?? $spot_type;

    // Security check for table name to prevent SQL injection via table name
    $allowed_tables = ['turfs', 'libraries', 'halls', 'gaming_zones'];
    if (!in_array($table, $allowed_tables)) {
        echo "<script>alert('Invalid spot type.'); window.history.back();</script>";
        exit;
    }

    $owner_query = $conn->prepare("SELECT owner_id, email_address FROM $table WHERE id = ?");
    $owner_query->bind_param("i", $spot_id);
    $owner_query->execute();
    $res = $owner_query->get_result();
    if ($row = $res->fetch_assoc()) {
        $owner_id = $row['owner_id'];
        $owner_email = $row['email_address']; // Keep for email notification if needed
    } else {
        echo "<script>alert('Spot not found.'); window.history.back();</script>";
        exit;
    }
    $owner_query->close();

    $sql = "INSERT INTO bookings (spot_id, spot_type, customer_id, owner_id, customer_name, booking_date, booking_time, status, owner_email) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isiissss", $spot_id, $spot_type, $customer_id, $owner_id, $customer_name, $booking_date, $booking_time, $owner_email);

    if ($stmt->execute()) {
        echo "<script>alert('Booking request submitted successfully! The owner will contact you shortly.'); window.history.back();</script>";
    } else {
        echo "<script>alert('Error submitting booking: " . $conn->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../index.php");
}
?>