<?php
session_start();

// $servername = "sql306.infinityfree.com";
// $username = "if0_41388507";
// $password = "mysql03072025";
// $dbname = "if0_41388507_spoton";
require_once __DIR__ . '/../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($password === $confirmPassword) {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT * FROM customers WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Email already registered!'); window.location.href='register.html';</script>";
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert into customers table (renamed from signup)
        $sql = "INSERT INTO customers (username, pasword, confirm_password, email)
                VALUES ('$username', '$hashed_password', 'hashed', '$email')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['customer_logged_in'] = true;
            $_SESSION['customer_id'] = mysqli_insert_id($conn);
            $_SESSION['customer_name'] = $username;
            $_SESSION['customer_email'] = $email;

            header("Location: ../index.php");
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    }
}
?>