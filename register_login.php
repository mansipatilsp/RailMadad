<?php
require 'db_connect_login.php';  // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = trim($_POST['user-id']); // User Email/Mobile
    $password = trim($_POST['password']); // User Password

    // Validate if fields are empty
    if (empty($user_id) || empty($password)) {
        echo "<script>alert('Please fill in all fields.'); window.location.href='index.html';</script>";
        exit();
    }

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Prepare SQL Query to insert user
        $stmt = $conn->prepare("INSERT INTO users (user_id, password_hash) VALUES (:user_id, :password)");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':password', $hashed_password);

        // Execute the query
        if ($stmt->execute()) {
            echo "<script>alert('Registration successful!'); window.location.href='index.html';</script>";
        } else {
            echo "<script>alert('Error registering user. Please try again.'); window.location.href='index.html';</script>";
        }
    } catch (PDOException $e) {
        echo "<script>alert('Database error: " . $e->getMessage() . "'); window.location.href='index.html';</script>";
    }
}
?>
