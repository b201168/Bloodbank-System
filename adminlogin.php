<?php
// Start session
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'bloodbank');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the login credentials
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to check if the email exists in the admin table
    $sql = "SELECT * FROM admin WHERE email='$email'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Use password_verify to check if the entered password matches the hashed password in the database
        if ($password==$row['password']) {
            // Store email in session to track the admin's login
            $_SESSION['admin_email'] = $email;
            // Redirect to the dashboard
            header("Location: n2.html");
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "No user found with that email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <form method="POST" action="">
        <h2>Admin Login</h2>
        
        <label>Email</label>
        <input type="email" name="email" required>
        
        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <a href="index.php"><button>Back to Home</button></a>

</body>
</html>

