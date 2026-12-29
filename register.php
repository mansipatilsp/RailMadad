<?php
include 'db_connect.php'; // Include database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];
    $mobile_number = trim($_POST['mobile-number']);
    $email = trim($_POST['email']);
    $otp = trim($_POST['otp']);

    // Validate if required fields are empty
    if (empty($name) || empty($password) || empty($confirm_password) || empty($mobile_number) || empty($email) || empty($otp)) {
        echo "<script>alert('Error: All fields are required.'); window.history.back();</script>";
        exit();
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Error: Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    // Check if mobile number already exists
    $check_sql = "SELECT * FROM signuptable WHERE mobile_number = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $mobile_number);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Error: This mobile number is already registered.'); window.history.back();</script>";
        exit();
    }
    $check_stmt->close();

    // Hash the password before storing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user data into the database
    $sql = "INSERT INTO signuptable (name, password, mobile_number, email, otp) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        echo "<script>alert('Error: Database error. Please try again later.'); window.history.back();</script>";
        exit();
    }

    $stmt->bind_param("sssss", $name, $hashed_password, $mobile_number, $email, $otp);

    if ($stmt->execute()) {
        echo "<script>
                alert('Registration successful!');
                window.location.href = 'success.html'; // Redirect to success page
              </script>";
        exit();
    } else {
        echo "<script>alert('Error: " . $stmt->error . "'); window.history.back();</script>";
    }

    // Close connections
    $stmt->close();
    $conn->close();
}
?>
