<?php
$conn = new mysqli('localhost', 'root', '', 'bloodbank');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = $_POST['request_id'];

    $sql = "UPDATE blood_requests SET status=1 WHERE id=$request_id";
    if ($conn->query($sql) === TRUE) {
        echo "Request accepted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

header("Location: dashboard.php");
?>

