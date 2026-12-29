<?php
session_start();
include 'admin_db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Query to check admin credentials
    $sql = "SELECT * FROM admin_credentials WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Check if the password matches
        if ($password === $row['password']) {  
            $_SESSION['admin_name'] = $row['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid Password!'); window.location.href='admin_login.html';</script>";
        }
    } else {  
        echo "<script>alert('Invalid Username!'); window.location.href='admin_login.html';</script>";
    }
}
?>