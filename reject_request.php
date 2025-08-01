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

// Get the blood request ID from the URL
$request_id = $_GET['id'];

// Update the status of the request to 'rejected' (status = 2)
$sql = "UPDATE blood_requests SET status = 2 WHERE id = $request_id";

if ($conn->query($sql) === TRUE) {
    echo "Request rejected successfully!";
    // Redirect back to dashboard after 2 seconds
    header("refresh:2;url=dashboard.php");
} else {
    echo "Error: " . $conn->error;
}
?>

