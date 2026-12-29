<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true); // Create uploads directory if not exists
}

if ($_FILES["image"]["error"] == 0) {
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    
    // Move uploaded file
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Run Python script to check blur
        $command = escapeshellcmd("python blur_detection.py " . escapeshellarg($target_file));
        $output = shell_exec($command);
        
        echo json_encode(["message" => trim($output)]);
    } else {
        echo json_encode(["message" => "File upload failed."]);
    }
} else {
    echo json_encode(["message" => "No image uploaded."]);
}
?>
