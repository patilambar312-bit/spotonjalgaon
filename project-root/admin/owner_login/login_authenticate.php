<?php
session_start();
include '../connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Use Prepared Statement to prevent SQL Injection
    // Note: 'pasword' column name preserved from original code
    $stmt = $conn->prepare("SELECT * FROM owner_signup WHERE email=? AND pasword=?");
    if ($stmt) {
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Store data in session
            $_SESSION['owner_logged_in'] = true;
            $_SESSION['owner_id'] = $row['Id'];
            $_SESSION['owner_email'] = $row['email'];
            $_SESSION['owner_name'] = $row['username'];

            // Check if owner has any spots
            $owner_id = $row['Id'];
            $has_spots = false;
            $tables = ['turfs', 'libraries', 'halls', 'gaming_zones'];

            foreach ($tables as $table) {
                // Use prepared statement for check as well
                $check_stmt = $conn->prepare("SELECT 1 FROM $table WHERE owner_id = ? LIMIT 1");
                if ($check_stmt) {
                    $check_stmt->bind_param("i", $owner_id);
                    $check_stmt->execute();
                    $check_stmt->store_result();
                    if ($check_stmt->num_rows > 0) {
                        $has_spots = true;
                        $check_stmt->close();
                        break;
                    }
                    $check_stmt->close();
                }
            }

            if ($has_spots) {
                header("Location: ../dashboard/dashboard.php");
            } else {
                header("Location: ../wdywtd.php");
            }
            exit;
        } else {
            echo "<script>alert('Login unsuccessful! Email or password is incorrect.'); window.location.href='login.php';</script>";
        }
        $stmt->close();
    } else {
        error_log("Prepare failed: " . $conn->error);
        echo "<script>alert('System error. Please try again later.'); window.location.href='login.php';</script>";
    }
}
?>