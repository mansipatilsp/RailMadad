<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "finaldatabase";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure request is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Debugging: print received data
    echo "<pre>";
    print_r($_POST);
    print_r($_FILES);
    echo "</pre>";

    $mobile_no = $_POST['mobile-no'] ?? '';
    $journey_details = $_POST['journey-details'] ?? '';
    $pnr_no = $_POST['pnr-no'] ?? '';
    $type_of_complaint = $_POST['type-of-complaint'] ?? '';
    $grievance_description = $_POST['grievance-description'] ?? '';

    // Validate required fields
    if (empty($mobile_no) || empty($pnr_no) || empty($type_of_complaint) || empty($grievance_description)) {
        die("Error: Missing required fields.");
    }

    // File Upload Handling
    $target_dir = "uploads/";
    $image_path = ""; // Default empty path

    if (!empty($_FILES["image-upload"]["name"])) {
        $image_name = basename($_FILES["image-upload"]["name"]);
        $target_file = $target_dir . $image_name;

        // Ensure the uploads directory exists
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES["image-upload"]["tmp_name"], $target_file)) {
            $image_path = $target_file; // Store the file path
        } else {
            die("File upload failed: " . $_FILES["image-upload"]["error"]);
        }
    }

    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO grievancetable (mobile_no, journey_details, pnr_no, type_of_complaint, file_path, description) VALUES (?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Statement preparation failed: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $mobile_no, $journey_details, $pnr_no, $type_of_complaint, $image_path, $grievance_description);

    if ($stmt->execute()) {
        echo "<script>alert('Grievance Submitted Successfully'); window.location.href='form.html';</script>";
    } else {
        die("Execution failed: " . $stmt->error);
    }

    $stmt->close();
}

$conn->close();
?>
