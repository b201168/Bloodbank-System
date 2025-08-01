<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'Mail/Exception.php';
require 'Mail/PHPMailer.php';
require 'Mail/SMTP.php';

$conn = new mysqli('localhost', 'root', '', 'bloodbank');
$mail = new PHPMailer(true);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Allow GET requests temporarily for debugging
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    die("Invalid request method: " . $_SERVER['REQUEST_METHOD']);
}

// Fetch and validate input
$request_id = $_POST['id'] ?? $_GET['id'] ?? null;
$name = $_POST['name'] ?? $_GET['name'] ?? null;
//$email = $_POST['email'] ?? $_GET['email'] ?? null;
$email = urldecode($_GET['email']);
echo $email;
$blood_group = $_POST['blood_group'] ?? $_GET['blood_group'] ?? null;

if (empty($request_id) || !is_numeric($request_id)) {
    die("Invalid request ID provided.");
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid or missing email address.");
}

// Fetch the blood group for the request
$query = "SELECT blood_group FROM blood_requests WHERE id = $request_id";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $request = $result->fetch_assoc();
    $blood_group = $request['blood_group'];

    // Update the request status to "Accepted"
    $update_request = "UPDATE blood_requests SET status = 1 WHERE id = $request_id";
    if ($conn->query($update_request) === TRUE) {
        // Fetch one donor with the same blood group who is "available" (status = 1)
        $donor_query = "SELECT id FROM donors WHERE blood_group = '$blood_group' AND status = 1 LIMIT 1";
        $donor_result = $conn->query($donor_query);

        if ($donor_result && $donor_result->num_rows > 0) {
            // Update the first donor's status to 0
            $donor = $donor_result->fetch_assoc();
            $donor_id = $donor['id'];

            $update_donor = "UPDATE donors SET status = 0 WHERE id = $donor_id LIMIT 1";
            if ($conn->query($update_donor) === TRUE) {
                // Success: Send email notification
                $mail = new PHPMailer(true);
                try {
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'rajendraprasadramavath130@gmail.com'; // Replace with your email
                    $mail->Password = 'fyzvbryhewtorgdi';   // Replace with your email app password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port = 465;

                    // Recipients
                    $mail->setFrom('rajendraprasadramavath130@gmail.com', 'Blood Bank Management System');
                    $mail->addAddress($email, $name);

                    // Content
                    $mail->isHTML(true);
                    $mail->Subject = 'Blood Request Approved - Blood Bank Management System';
                    $mail->Body = "
                    <html>
                        <body>
                            <h2 style='color: #d32f2f;'>Hello, $name!</h2>
                            <p>We are pleased to inform you that your request for blood has been accepted by the <strong>Blood Bank Management System</strong>.</p>
                            <p>Thank you for contacting our website. Here are the details:</p>
                            <ul>
                                <li><strong>Name:</strong> $name</li>
                                <li><strong>Blood Group:</strong> $blood_group</li>
                            </ul>
                            <p style='color: #d32f2f;'>Thank you for your incredible contribution!</p>
                            <p>Warm regards,</p>
                            <p>The Blood Bank Management Team</p>
                        </body>
                    </html>
                    ";

                    $mail->send();
                    echo "Confirmation email has been sent!";
                } catch (Exception $e) {
                    die("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
                }

                // Redirect to the dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                die("Error updating donor: " . $conn->error);
            }
        } else {
            die("No available donors found with blood group $blood_group.");
        }
    } else {
        die("Error updating request: " . $conn->error);
    }
} else {
    die("Request not found or query error: " . $conn->error);
}

$conn->close();
?>
