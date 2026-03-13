<?php
    $email = $_POST['email'];

    $token = bin2hex(random_bytes(16));
    $link = "http://localhost/project/verify.php?token=$token";
    $subject = "Verify Your Email";
    $message = "Click this link to verify your email: $link";
    $headers = "From: noreply@yoursite.com";

    mail($email, $subject, $message, $headers);

    echo "Verification email sent!";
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