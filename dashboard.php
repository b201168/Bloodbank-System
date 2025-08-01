<?php
// Start session
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'bloodbank');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the admin is logged in
if (!isset($_SESSION['admin_email'])) {
    header("Location: adminlogin.php");
    exit();
}

// Fetch all pending blood requests
$sql = "SELECT br.id, br.blood_group, r.name, r.email, br.status 
        FROM blood_requests br 
        JOIN receivers r ON br.receiver_id = r.id 
        WHERE br.status = 0"; // Pending status is 0

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
 <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Admin Dashboard</h2>

<!-- Display pending blood requests -->
<h3>Pending Blood Requests</h3>
<table>
    <thead>
        <tr>
            <th>Request ID</th>
            <th>Receiver Name</th>
            <th>Email</th>
            <th>Blood Group</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['blood_group']}</td>
                <td>
                    <a href='accept_request.php?id=" . urlencode($row['id']) . "&name=" . urlencode($row['name']) . "&email=" . urlencode($row['email']) . "&blood_group=" . urlencode($row['blood_group']) . "'>Accept</a>
                </td>
                <td>
                    <a href='reject_request.php?id={$row['id']}'>Reject</a>
                </td>
            </tr>";
            
            }
        } else {
            echo "<tr><td colspan='5'>No pending requests</td></tr>";
        }
        ?>
    </tbody>
</table>

<a href="n2.html"><button>Back</button></a>

</body>
</html>

