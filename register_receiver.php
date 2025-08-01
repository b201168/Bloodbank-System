<?php
// Enable error reporting
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'Mail/Exception.php';
require 'Mail/PHPMailer.php';
require 'Mail/SMTP.php';
// Check connection
$mail = new PHPMailer(true);
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli('localhost', 'root', '', 'bloodbank');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password =$conn->real_escape_string($_POST['password']); // Hash password
    $blood_group = $conn->real_escape_string($_POST['blood_group']);
    $phone = $conn->real_escape_string($_POST['phone']);

    $sql = "INSERT INTO receivers(name, email, password, blood_group) VALUES ('$name', '$email', '$password', '$blood_group')";

    if ($conn->query($sql) === TRUE) {
        $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'rajendraprasadramavath130@gmail.com';                     //SMTP username
            $mail->Password   = 'fyzvbryhewtorgdi';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom('rajendraprasadramavath130@gmail.com', 'Blood Bank Management System');
            $mail->addAddress("$email", "$name");     //Add a recipient
        
            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'Welcome to Blood Bank Management System';
            $mail->Body    = "
                <html>
                    <body>
                        <h2 style='color: #d32f2f;'>Welcome, $name!</h2>
                        <p>Thank you for registering as a receiver with the <strong>Blood Bank Management System</strong>.</p>
                        <p>We are here to support you in finding the right blood donor when you need it. Together, we aim to save lives and make a difference!</p>
                        <p><strong>Details:</strong></p>
                        <ul>
                            <li><strong>Name:</strong> $name</li>
                            <li><strong>Blood Group:</strong> $blood_group</li>
                            <li><strong>Contact:</strong> $phone</li>
                        </ul>
                        <p style='color: #d32f2f;'>Thank you for being a life-saver!</p>
                        <p>Warm regards,</p>
                        <p>The Blood Bank Management Team</p>
                    </body>
                </html>
            ";

            $mail->send();

        echo "<p style='color: green;'>Registration successful!</p>";
    } else {
        echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receiver Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="" method="POST">
        <h2>Receiver Registration</h2>
        <label>Name:</label>
        <input type="text" name="name" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Password:</label>
        <input type="text" name="password" required>
        <label>Blood Group:</label>
        <input type="text" name="blood_group" required>
        <label>Phone:</label>
        <input type="text" name="phone">
        <button type="submit">Register</button>
    </form>
    <a href="receiverlogin.php">Back to Login</a>
</body>
</html>

