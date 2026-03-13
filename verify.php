<?php
// This script handles email verification
$token = $_GET['token'] ?? '';
$error = '';
$success = '';
$email = '';

// Check if token is provided
if (empty($token)) {
    $error = 'No verification token provided.';
} else {
    // Read tokens from file
    $file = 'tokens.json';
    $tokens = [];
    
    if (file_exists($file)) {
        $tokens = json_decode(file_get_contents($file), true);
    }
    
    // Check if token exists
    if (!isset($tokens[$token])) {
        $error = 'Invalid or expired verification token.';
    } else {
        $token_data = $tokens[$token];
        $email = $token_data['email'];
        
        // Check if token is expired (24 hours)
        if (time() - $token_data['created'] > 86400) {
            $error = 'Verification token has expired. Please request a new verification email.';
            unset($tokens[$token]); // Remove expired token
            file_put_contents($file, json_encode($tokens));
        } elseif ($token_data['verified']) {
            $error = 'This email has already been verified.';
        } else {
            // Token is valid, show verification form
            $show_verify_form = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .email-display {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 18px;
            color: #667eea;
            font-weight: bold;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
            margin: 10px;
        }
        button:hover {
            background: #218838;
        }
        button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .message {
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .loading {
            display: none;
            color: #667eea;
            font-style: italic;
        }
        .checkmark {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!empty($error)): ?>
            <div class="message error">
                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
            <p><a href="index.html" style="color: #667eea;">Request new verification email</a></p>
        <?php elseif (!empty($success)): ?>
            <div class="checkmark">✓</div>
            <div class="message success">
                <strong>Success!</strong> <?php echo htmlspecialchars($success); ?>
            </div>
            <p><a href="index.html" style="color: #667eea;">Go back to home</a></p>
        <?php else: ?>
            <h2>Verify Your Email</h2>
            <p>Please confirm that you want to verify this email address:</p>
            <div class="email-display"><?php echo htmlspecialchars($email); ?></div>
            
            <form id="verifyForm">
                <button type="submit" id="verifyBtn">Verify Email Address</button>
            </form>
            
            <div class="loading" id="loading">Verifying...</div>
            
            <div id="result"></div>
        <?php endif; ?>
    </div>

    <?php if (isset($show_verify_form) && $show_verify_form): ?>
    <script>
        document.getElementById('verifyForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const verifyBtn = document.getElementById('verifyBtn');
            const loading = document.getElementById('loading');
            const result = document.getElementById('result');
            
            // Show loading state
            verifyBtn.disabled = true;
            loading.style.display = 'block';
            
            // Send verification request
            fetch('process_verification.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'token=<?php echo urlencode($token); ?>'
            })
            .then(response => response.json())
            .then(data => {
                loading.style.display = 'none';
                
                if (data.success) {
                    result.innerHTML = `
                        <div class="message success">
                            <strong>Success!</strong> ${data.message}
                        </div>
                        <p><a href="index.html" style="color: #667eea;">Go back to home</a></p>
                    `;
                } else {
                    result.innerHTML = `
                        <div class="message error">
                            <strong>Error:</strong> ${data.message}
                        </div>
                    `;
                    verifyBtn.disabled = false;
                }
            })
            .catch(error => {
                loading.style.display = 'none';
                result.innerHTML = `
                    <div class="message error">
                        <strong>Error:</strong> Failed to verify email. Please try again.
                    </div>
                `;
                verifyBtn.disabled = false;
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>
