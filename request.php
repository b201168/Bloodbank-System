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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_SESSION['receiver_email'];
    $name = $_POST['name']; // Get the name from the form
    $blood_group = $_POST['blood_group'];

    // Get receiver ID based on the session email
    $receiver_query = "SELECT id FROM receivers WHERE email='$email'";
    $receiver_result = $conn->query($receiver_query);

    if ($receiver_result->num_rows > 0) {
        $receiver = $receiver_result->fetch_assoc();
        $receiver_id = $receiver['id'];

        // Insert the blood request into the database
        $sql = "INSERT INTO blood_requests (receiver_id, name, blood_group, status) VALUES ($receiver_id, '$name', '$blood_group', 0)";
        if ($conn->query($sql) === TRUE) {
            echo "<p>Request submitted successfully!</p>";
        } else {
            echo "<p>Error: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>Error: Receiver not found.</p>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Blood</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <form method="POST" action="">
            <h2>Request Blood</h2>

            <!-- Name input -->
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" placeholder="Enter your name" required>

            <!-- Blood group dropdown -->
            <label for="blood_group">Blood Group</label>
            <select name="blood_group" id="blood_group" required>
                <option value="">Select Blood Group</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>

            <button type="submit">Submit</button>
        </form>

        <!-- Link to view request status -->
        <a href="requeststatus.php"><button>View Request Status</button></a>
        <a href="index.php"><button>Back to Home</button></a>
    </main>
</body>
</html>

