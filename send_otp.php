<?php
session_start();

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["email"])) {
    $email = $_POST["email"];
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit();
    }

    $otp = rand(100000, 999999);
    $_SESSION["otp"] = $otp;

    $mail = new PHPMailer(true);
    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Gmail SMTP
        $mail->SMTPAuth = true;
        $mail->Username = 'kacholesharvari@gmail.com'; // Replace with your Gmail
        $mail->Password = 'mcgr kkth sroh pddr'; // Use an App Password for Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email settings
        $mail->setFrom('kacholesharvari@gmail.com', 'RailMadad OTP Service'); // Use the same Gmail as Username
        $mail->addAddress($email);
        $mail->Subject = 'Your OTP Code';
        $mail->Body = "Your OTP for verification is: " . $otp;

        $mail->send();
        echo "OTP sent successfully to " . htmlspecialchars($email);
    } catch (Exception $e) {
        echo "OTP sending failed. Error: " . $mail->ErrorInfo;
    }
} else {
    echo "Invalid request";
}
?>
