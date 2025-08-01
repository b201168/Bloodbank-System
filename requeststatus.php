<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'bloodbank');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Redirect to login if not logged in
if (!isset($_SESSION['receiver_email'])) {
    header("Location: receiverlogin.php");
    exit();
}

// Get the logged-in receiver's email
$email = $_SESSION['receiver_email'];

// Fetch receiver ID
$receiver_query = "SELECT id FROM receivers WHERE email='$email'";
$receiver_result = $conn->query($receiver_query);

if ($receiver_result->num_rows > 0) {
    $receiver = $receiver_result->fetch_assoc();
    $receiver_id = $receiver['id'];

    // Fetch all blood requests for this receiver
    $request_query = "SELECT name,blood_group, status FROM blood_requests WHERE receiver_id=$receiver_id";
    $request_result = $conn->query($request_query);
       
    // Fetch all donors who can fulfill requests
    $donor_query = "SELECT * FROM donors where status=0";

    $donor_result = $conn->query($donor_query);
} else {
    echo "<h1>No requests found!</h1>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h2>Your Blood Request Status</h2>

        <table>
            <thead>
                <tr>
                   <th>Name</th>
                    <th>Blood Group</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($request_result->num_rows > 0) {
                    while ($row = $request_result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['blood_group']) . "</td>";
                        echo "<td>";
                        if ($row['status'] == 0) {
                            echo "Pending";
                        } elseif ($row['status'] == 1) {
                            echo "Accepted";
                        } elseif ($row['status'] == 2) {
                            echo "Rejected";
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='2'>No requests found.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <h2>Available Donors</h2>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Blood Group</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($donor_result->num_rows > 0) {
                    while ($donor = $donor_result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($donor['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($donor['contact']) . "</td>";
                        echo "<td>" . htmlspecialchars($donor['blood_group']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No donors available.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <a href="request.php"><button>Request More Blood</button></a>
        <a href="index.php"><button>Back to Home</button></a>
    </main>
</body>
</html>

