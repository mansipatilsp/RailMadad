<?php
$host = "localhost";
$user = "root"; // Change if you have a different MySQL username
$pass = ""; // Change if you have a MySQL password
$dbname = "finaldatabase";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
