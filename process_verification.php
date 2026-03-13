<?php
// This script processes the email verification
header('Content-Type: application/json');

// Get the token from POST request
$token = $_POST['token'] ?? '';

$response = [
    'success' => false,
    'message' => ''
];

if (empty($token)) {
    $response['message'] = 'No verification token provided.';
    echo json_encode($response);
    exit;
}

// Read tokens from file
$file = 'tokens.json';
$tokens = [];

if (file_exists($file)) {
    $tokens = json_decode(file_get_contents($file), true);
}

// Check if token exists
if (!isset($tokens[$token])) {
    $response['message'] = 'Invalid or expired verification token.';
    echo json_encode($response);
    exit;
}

$token_data = $tokens[$token];

// Check if token is expired (24 hours)
if (time() - $token_data['created'] > 86400) {
    $response['message'] = 'Verification token has expired. Please request a new verification email.';
    // Remove expired token
    unset($tokens[$token]);
    file_put_contents($file, json_encode($tokens));
    echo json_encode($response);
    exit;
}

// Check if already verified
if ($token_data['verified']) {
    $response['message'] = 'This email has already been verified.';
    echo json_encode($response);
    exit;
}

// Mark token as verified
$tokens[$token]['verified'] = true;
$tokens[$token]['verified_at'] = time();

// Save updated tokens
file_put_contents($file, json_encode($tokens));

// Success response
$response['success'] = true;
$response['message'] = 'Email verified successfully! Welcome aboard.';
$response['email'] = $token_data['email'];

echo json_encode($response);
?>
