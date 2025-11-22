<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate passwords match
    if ($password !== $confirm_password) {
        $_SESSION['error'] = 'Passwords do not match';
        header('Location: signup.php');
        exit();
    }

    // Check if username exists
    $check_sql = "SELECT id FROM users WHERE username = '$username'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $_SESSION['error'] = 'Username already exists';
        header('Location: signup.php');
        exit();
    }

    // Hash password and insert user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (full_name, username, password, role) VALUES ('$full_name', '$username', '$hashed_password', 'admin')";

    if ($conn->query($sql)) {
        $_SESSION['success'] = 'Account successfully created. You can now login.';
        header('Location: index.php');
        exit();
    } else {
        $_SESSION['error'] = 'Error creating account';
        header('Location: signup.php');
        exit();
    }
}
?>
