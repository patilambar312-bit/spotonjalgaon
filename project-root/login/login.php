<?php
session_start();

require_once __DIR__ . '/../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Check for both username and email
    $sql = "SELECT * FROM customers WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Check password (using 'pasword' column as per DB schema)
        if (password_verify($password, $row['pasword'])) {
            $_SESSION['customer_logged_in'] = true;
            $_SESSION['customer_id'] = $row['Id'];
            $_SESSION['customer_name'] = $row['username'];
            $_SESSION['customer_email'] = $row['email'];

            header("Location: ../index.php");
            exit;
        } else {
            echo "<script>alert('Invalid Password!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('User not found!'); window.history.back();</script>";
    }
    $stmt->close();
}
?>