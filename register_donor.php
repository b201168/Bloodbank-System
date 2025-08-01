<?php
$conn = new mysqli('localhost', 'root', '', 'bloodbank');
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

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $blood_group = $conn->real_escape_string($_POST['blood_group']);
    $phone = $conn->real_escape_string($_POST['phone']);

    // Using prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO donors (name, email, password, blood_group, contact) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $password, $email, $blood_group, $phone);

    if ($stmt->execute()) {
        echo "Registration successful!";

        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                       //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'rajendraprasadramavath130@gmail.com';  //SMTP username
            $mail->Password   = 'fyzvbryhewtorgdi';                                     //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;                                    //TCP port to connect to

            //Recipients
            $mail->setFrom('rajendraprasadramavath130@gmail.com', 'Blood Bank Management System');
            $mail->addAddress("$email", "$name");                           //Add a recipient
        
            //Content
            $mail->isHTML(true);                                        //Set email format to HTML
            $mail->Subject = 'Welcome to Blood Bank Management System';
            $mail->Body    = "
                <html>
                    <body>
                        <h2 style='color: #d32f2f;'>Welcome, $name!</h2>
                        <p>Thank you for registering as a donor with the <strong>Blood Bank Management System</strong>.</p>
                        <p>Your contribution as a blood donor is invaluable and can save many lives. Together, we can make a difference!</p>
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
            echo 'Confirmation email has been sent!';
        } catch (Exception $e) {
            echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "Error: " . $conn->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="" method="POST">
        <h2>Donor Registration</h2>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
          <label for="email">Password:</label>
        <input type="password" id="password" name="password" required>
        <label for="blood_group">Blood Group:</label>
        <input type="text" id="blood_group" name="blood_group" required>
        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" required>
        <button type="submit">Register</button>
    </form>
    <a href="donorlogin.php">Back to Login</a>
</body>
</html>

