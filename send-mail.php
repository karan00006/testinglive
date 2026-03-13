<?php
    // send-mail.php by clicking the button in register button the email will be sent to the user for verification
    require 'vendor/autoload.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    $mail = new PHPMailer(true);
    $email = "karanjee.1803@gmail.com";
    $token = bin2hex(random_bytes(16)); 
    $verify_link = "http://localhost/project/verify.php?token=$token";

try {

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $_POST['email'];
    $mail->Password = 'your_app_password';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('yourgmail@gmail.com', 'Email Verification');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Verify Your Email';
    $mail->Body = "Click this link to verify your email:
    <a href='$verify_link'>Verify Email</a>";

    $mail->send();

    echo "Verification email sent";

} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verify</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <form action="send_verification.php" method="POST">
    <input type="email" name="email" placeholder="Enter Email" required>
    <button type="submit">Register</button>
</form>
    <script src="/assets/js/main.js"></script>
</body>

</html>