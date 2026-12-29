<?php
include 'db_connect.php'; // Include database connection

if(isset($_POST['complaint_id']) && isset($_POST['new_status'])) {
    $complaint_id = $_POST['complaint_id'];
    $new_status = $_POST['new_status'];

    $sql = "UPDATE grievancetable SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $new_status, $complaint_id);

    if($stmt->execute()) {
        echo "<script>alert('Status updated successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error updating status');</script>";
    }
}
?>
