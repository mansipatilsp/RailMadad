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

// Search & filter functionality
$search = $_GET['search'] ?? '';
$filter_query = " WHERE 1 ";

if (!empty($search)) {
    $filter_query .= " AND (pnr_no LIKE '%$search%' OR mobile_no LIKE '%$search%' OR type_of_complaint LIKE '%$search%') ";
}

// Fetch grievances with search filter
$sql = "SELECT id, mobile_no, journey_details, pnr_no, type_of_complaint, file_path, description, submitted_at, status 
        FROM grievancetable $filter_query ORDER BY submitted_at DESC";
$result = $conn->query($sql);

// Fetch data for analytics
$chartData = $conn->query("SELECT type_of_complaint, COUNT(*) as count FROM grievancetable GROUP BY type_of_complaint")->fetch_all(MYSQLI_ASSOC);
$statusData = $conn->query("SELECT status, COUNT(*) as count FROM grievancetable GROUP BY status")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { text-align: center; }
        .container { max-width: 1200px; margin: auto; }
        .charts-container { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .chart-box { width: 45%; max-width: 500px; }
        .search-container { text-align: right; margin-bottom: 10px; }
        input[type="text"] { padding: 8px; width: 300px; }
        button { padding: 8px 12px; background: #007BFF; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; cursor: pointer; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        img { max-width: 100px; max-height: 100px; }
        select, .status-btn { padding: 5px; }
        .export-buttons { margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Grievance Dashboard</h2>

    <div class="search-container">
        <form method="GET">
            <input type="text" name="search" placeholder="Search by PNR, Mobile, Type" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="export-buttons">
        <button onclick="window.location.href='export_csv.php'">Export CSV</button>
        <button onclick="window.location.href='export_pdf.php'">Export PDF</button>
    </div>

    
    <table>
        <tr>
            <th>ID</th>
            <th>Mobile No</th>
            <th>Journey Details</th>
            <th>PNR No</th>
            <th>Complaint Type</th>
            <th>Description</th>
            <th>File</th>
            <th>Submitted At</th>
            <th>Status</th>
            <th>Update</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['mobile_no']}</td>
                        <td>{$row['journey_details']}</td>
                        <td>{$row['pnr_no']}</td>
                        <td>{$row['type_of_complaint']}</td>
                        <td>{$row['description']}</td>
                        <td>";
                if (!empty($row['file_path']) && file_exists($row['file_path'])) {
                    echo "<a href='{$row['file_path']}' target='_blank'>View File</a>";
                } else {
                    echo "No File";
                }
                echo "</td>
                        <td>{$row['submitted_at']}</td>
                        <td>{$row['status']}</td>
                        <td>
                            <form action='update_status.php' method='POST'>
                                <input type='hidden' name='complaint_id' value='{$row['id']}'>
                                <select name='new_status'>
                                    <option value='Pending' " . ($row['status'] == 'Pending' ? 'selected' : '') . ">Pending</option>
                                    <option value='In Progress' " . ($row['status'] == 'In Progress' ? 'selected' : '') . ">In Progress</option>
                                    <option value='Resolved' " . ($row['status'] == 'Resolved' ? 'selected' : '') . ">Resolved</option>
                                </select>
                                <button type='submit' class='status-btn'>Update</button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='10' style='text-align:center;'>No grievances found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</div>
<div class="charts-container">
        <div class="chart-box">
            <canvas id="complaintChart"></canvas>
        </div>
        <div class="chart-box">
            <canvas id="statusChart"></canvas>
        </div>
    </div>


<script>
    const complaintData = <?php echo json_encode($chartData); ?>;
    const statusData = <?php echo json_encode($statusData); ?>;
    
    new Chart(document.getElementById('complaintChart'), {
        type: 'bar',
        data: {
            labels: complaintData.map(d => d.type_of_complaint),
            datasets: [{ label: 'Complaints', data: complaintData.map(d => d.count), backgroundColor: 'blue' }]
        }
    });
    
    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: statusData.map(d => d.status),
            datasets: [{ data: statusData.map(d => d.count), backgroundColor: ['green', 'yellow', 'red'] }]
        }
    });
</script>

</body>
</html>