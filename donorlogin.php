<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'bloodbank');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM donors WHERE email='$email' AND password='$password'");
    if ($result->num_rows > 0) {
        $_SESSION['donor_email'] = $email;
        header("Location: donate.php");
    } else {
        echo "<p class='error'>Invalid Login!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Login</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <form method="POST" action="">
            <h2>Donor Login</h2>
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <!-- Register Link -->
        <center><p>Don't have an account? <a href="register_donor.php">Register here</a></p><br> </center>
        
        <a href="index.php"><button class="back-btn">Back to Home</button></a>
    </div>
</body>
</html>

