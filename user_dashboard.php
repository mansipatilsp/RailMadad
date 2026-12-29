<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "finaldatabase";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user identifier (mobile_no or PNR)
$user_mobile = $_SESSION['user_mobile'] ?? '';  // Assuming the user is logged in
$search_pnr = $_GET['pnr'] ?? ''; // Allow search by PNR

$filter_query = " WHERE 1 ";
$params = [];
$types = "";

// Show complaints only for the logged-in user
if (!empty($user_mobile)) {
    $filter_query .= " AND mobile_no = ?";
    $params[] = $user_mobile;
    $types .= "s";
}

// Allow users to search by PNR
if (!empty($search_pnr)) {
    $filter_query .= " AND pnr_no = ?";
    $params[] = $search_pnr;
    $types .= "s";
}

// Fetch user's complaints
$sql = "SELECT id, pnr_no, type_of_complaint, description, submitted_at, status, rating, feedback 
        FROM grievancetable $filter_query ORDER BY submitted_at DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Complaint Status</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { text-align: center; }
        .search-container { text-align: center; margin-bottom: 20px; }
        input[type="text"] { padding: 8px; width: 250px; }
        button { padding: 8px 12px; background: #007BFF; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        .status { font-weight: bold; }
        .pending { color: orange; }
        .in-progress { color: blue; }
        .resolved { color: green; }
    </style>
</head>
<body>

<h2>User Complaint Dashboard</h2>

<!-- Search by PNR -->
<div class="search-container">
    <form method="GET">
        <input type="text" name="pnr" placeholder="Search by PNR Number" value="<?php echo htmlspecialchars($search_pnr); ?>">
        <button type="submit">Search</button>
    </form>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>PNR No</th>
        <th>Complaint Type</th>
        <th>Description</th>
        <th>Submitted At</th>
        <th>Status</th>
        <th>Rating</th>
        <th>Feedback</th>
        <th>Action</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $status_class = "";
            if ($row['status'] == "Pending") {
                $status_class = "pending";
            } elseif ($row['status'] == "In Progress") {
                $status_class = "in-progress";
            } elseif ($row['status'] == "Resolved") {
                $status_class = "resolved";
            }

            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['pnr_no']}</td>
                    <td>{$row['type_of_complaint']}</td>
                    <td>{$row['description']}</td>
                    <td>{$row['submitted_at']}</td>
                    <td class='status $status_class'>{$row['status']}</td>
                    <td>" . ($row['rating'] ?? 'Not Rated') . "</td>
                    <td>" . ($row['feedback'] ?? 'No Feedback') . "</td>
                    <td>";
            if ($row['status'] == "Resolved" && empty($row['rating'])) {
                echo "<form action='submit_feedback.php' method='POST'>
                        <input type='hidden' name='complaint_id' value='{$row['id']}'>
                        <label>Rate (1-5): </label>
                        <input type='number' name='rating' min='1' max='5' required>
                        <label>Feedback: </label>
                        <input type='text' name='feedback'>
                        <button type='submit'>Submit</button>
                      </form>";
            }
            echo "</td></tr>";
        }
    } else {
        echo "<tr><td colspan='9' style='text-align:center;'>No grievances found</td></tr>";
    }
    $conn->close();
    ?>
</table>

</body>
</html>