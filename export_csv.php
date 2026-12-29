<?php
include 'db_connect.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="complaints.csv"');

$output = fopen("php://output", "w");
fputcsv($output, array('ID', 'Mobile No', 'PNR No', 'Complaint Type', 'Status', 'Submitted At'));

$sql = "SELECT id, mobile_no, pnr_no, type_of_complaint, status, submitted_at FROM grievancetable";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}
fclose($output);
exit;
?>
