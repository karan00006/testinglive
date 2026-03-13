<?php
// This script sends verification emails using PHPMailer
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Get the email from the POST request
$email = $_POST['email'];

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address";
    exit;
}

// Generate a unique verification token
$token = bin2hex(random_bytes(32)); // Creates a 64-character random string

// Store the token and email in a simple file (in production, use a database)
$file = 'tokens.json';
$tokens = [];
if (file_exists($file)) {
    $tokens = json_decode(file_get_contents($file), true);
}

// Add new token with timestamp
$tokens[$token] = [
    'email' => $email,
    'created' => time(),
    'verified' => false
];

// Save tokens back to file
file_put_contents($file, json_encode($tokens));

// Create the verification link
$verify_link = "http://localhost/ajax/verify.php?token=" . $token;

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

try {
    // Server settings for Gmail SMTP
    $mail->isSMTP();                                    // Send using SMTP
    $mail->Host       = 'smtp.gmail.com';               // Gmail SMTP server
    $mail->SMTPAuth   = true;                           // Enable SMTP authentication
    $mail->Username   = 'yourgmail@gmail.com';          // YOUR Gmail address
    $mail->Password   = 'your_app_password';            // YOUR Gmail app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
    $mail->Port       = 587;                            // TCP port to connect to

    // Recipients
    $mail->setFrom('yourgmail@gmail.com', 'Email Verification System');
    $mail->addAddress($email);                          // Add recipient

    // Content
    $mail->isHTML(true);                                // Set email format to HTML
    $mail->Subject = 'Verify Your Email Address';
    
    // HTML email body
    $mail->Body    = "
        <html>
        <body style='font-family: Arial, sans-serif;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                <h2 style='color: #667eea;'>Email Verification</h2>
                <p>Thank you for signing up! Please click the button below to verify your email address:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='$verify_link' style='background: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;'>Verify Email</a>
                </div>
                <p style='color: #666; font-size: 14px;'>If the button doesn't work, you can also copy and paste this link into your browser:</p>
                <p style='color: #666; font-size: 12px; word-break: break-all;'>$verify_link</p>
                <p style='color: #999; font-size: 12px;'>This link will expire in 24 hours.</p>
            </div>
        </body>
        </html>
    ";
    
    // Plain text alternative for non-HTML email clients
    $mail->AltBody = "Please visit this link to verify your email: $verify_link";

    $mail->send();
    echo "Verification email sent! Please check your inbox.";

} catch (Exception $e) {
    echo "Failed to send email. Error: {$mail->ErrorInfo}";
}
?>
