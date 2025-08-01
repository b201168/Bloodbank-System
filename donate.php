<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'bloodbank');

if (!isset($_SESSION['donor_email'])) {
    header("Location: donorlogin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_SESSION['donor_email'];
    $blood_group = $_POST['blood_group'];
    $contact = $_POST['contact'];

    $sql = "UPDATE donors SET blood_group='$blood_group', contact='$contact', status=1 WHERE email='$email'";
    if ($conn->query($sql) === TRUE) {
        echo "Donation details saved successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Donate Blood</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST" action="">
        <h2>Donate Blood</h2>
        <label>Blood Group</label>
        <input type="text" name="blood_group" required>
        <label>Contact Number</label>
        <input type="text" name="contact" required>
        <button type="submit">Submit</button>
    </form>
    <a href="index.php"><button>Back to Home</button></a>
</body>
</html>

