<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'bloodbank');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM receivers WHERE email='$email' AND password='$password'");
    if ($result->num_rows > 0) {
        $_SESSION['receiver_email'] = $email;
        header("Location: request.php");
    } else {
        echo "Invalid Login!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Receiver Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST" action="">
        <h2>Receiver Login</h2>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>

    <!-- Register Link -->
   <center> <p>Don't have an account? <a href="register_receiver.php">Register here</a></p> </center>
     <a href="index.php"><button class="back-btn">Back to Home</button></a>
</body>
</html>

