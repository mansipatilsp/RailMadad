<?php
session_start();
require 'db.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = trim($_POST['user-id']);
    $password = trim($_POST['password']);

    // Check if user exists
    $stmt = $conn->prepare("SELECT id, user_id, email, mobile_no, password_hash FROM users WHERE user_id = ? OR email = ?");
    $stmt->bind_param("ss", $user_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['user_id'];
            $_SESSION['email'] = $user['email']; // ✅ Store email
            $_SESSION['user_mobile'] = $user['mobile_no']; // ✅ Store mobile number

            echo "<script>alert('Login Successful'); window.location.href='user_dashboard.php';</script>";
        } else {
            echo "<script>alert('Incorrect password. Please try again.'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('User not found. Please check your credentials.'); window.location.href='login.html';</script>";
    }

    $stmt->close();
}

$conn->close();
?>