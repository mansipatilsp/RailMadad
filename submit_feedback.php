<?php
session_start();
$conn = new mysqli("localhost", "root", "", "finaldatabase");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $complaint_id = $_POST['complaint_id'];
    $rating = $_POST['rating'];
    $feedback = $_POST['feedback'];

    $stmt = $conn->prepare("UPDATE grievancetable SET rating = ?, feedback = ? WHERE id = ?");
    $stmt->bind_param("isi", $rating, $feedback, $complaint_id);

    if ($stmt->execute()) {
        echo "Feedback submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
header("Location: user_dashboard.php");
exit();
?>