# Email Verification System

A complete email verification system built with PHP, PHPMailer, and JavaScript. This system allows users to enter their email address, receive a verification email, and verify their email by clicking a link.

## 🚀 How It Works

### Step 1: User Enters Email
- User visits `index.html`
- Enters their email address in the form
- Clicks "Send Verification Email" button

### Step 2: Email is Sent
- The system generates a unique verification token
- Stores the token with the user's email
- Sends an HTML email with a verification link

### Step 3: User Clicks Verification Link
- User receives email and clicks the verification link
- Opens `verify.php` with their unique token
- Sees their email address and a "Verify Email" button

### Step 4: Email is Verified
- User clicks "Verify Email" button
- System marks the email as verified
- Shows success message

## 📁 File Structure

```
/ajax/
├── index.html              # Main page with email input form
├── send_email.php          # Sends verification emails
├── verify.php              # Shows verification page
├── process_verification.php # Processes the verification
├── tokens.json             # Stores verification tokens
├── vendor/                 # PHPMailer library
└── README.md              # This file
```

## 🔧 Setup Instructions

### 1. Install PHPMailer
```bash
composer require phpmailer/phpmailer
```

### 2. Configure Email Settings
Edit `send_email.php` and update these lines:
```php
$mail->Username   = 'yourgmail@gmail.com';          // YOUR Gmail address
$mail->Password   = 'your_app_password';            // YOUR Gmail app password
```

### 3. Enable Gmail App Password
- Go to your Google Account settings
- Enable 2-factor authentication
- Generate an App Password for this application
- Use the App Password (not your regular password)

## 📖 Code Explanation (Beginner Friendly)

### index.html - The Frontend Form

**What it does:** Creates a beautiful form where users can enter their email.

**Key Parts:**

1. **The HTML Structure:**
```html
<form id="emailForm">
    <input type="email" id="email" placeholder="Enter your email address" required>
    <button type="submit">Send Verification Email</button>
</form>
```
- `type="email"` ensures users enter a valid email format
- `required` makes the field mandatory
- The form has an ID so JavaScript can interact with it

2. **The CSS Styling:**
```css
.container {
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}
```
- Creates a centered white box with rounded corners
- Adds a shadow for depth
- Uses a gradient background

3. **The JavaScript Magic:**
```javascript
document.getElementById('emailForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Stops the form from refreshing the page
    
    const email = document.getElementById('email').value;
    
    fetch('send_email.php', {
        method: 'POST',
        body: 'email=' + encodeURIComponent(email)
    })
});
```
- `e.preventDefault()` stops the page from reloading
- `fetch()` sends the email to our PHP script without page refresh
- `encodeURIComponent()` makes sure special characters in email are handled properly

### send_email.php - The Email Sender

**What it does:** Receives the email, generates a token, and sends a verification email.

**Key Parts:**

1. **Email Validation:**
```php
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address";
    exit;
}
```
- Uses PHP's built-in email validator
- Prevents fake emails from being processed

2. **Token Generation:**
```php
$token = bin2hex(random_bytes(32));
```
- `random_bytes(32)` creates 32 random bytes
- `bin2hex()` converts them to a 64-character hex string
- This creates a unique, secure token for each user

3. **Token Storage:**
```php
$tokens[$token] = [
    'email' => $email,
    'created' => time(),
    'verified' => false
];
file_put_contents('tokens.json', json_encode($tokens));
```
- Creates an array with user data
- Saves it as JSON in `tokens.json`
- In production, you'd use a database instead

4. **PHPMailer Setup:**
```php
$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
```
- Creates a new PHPMailer instance
- Configures it to use Gmail's SMTP server
- Sets up authentication

5. **Email Content:**
```php
$mail->Body = "
    <html>
    <body>
        <h2>Email Verification</h2>
        <a href='$verify_link'>Verify Email</a>
    </body>
    </html>
";
```
- Creates a beautiful HTML email
- Includes the verification link
- Professional appearance

### verify.php - The Verification Page

**What it does:** Shows the verification page with the user's email and verify button.

**Key Parts:**

1. **Token Validation:**
```php
if (!isset($tokens[$token])) {
    $error = 'Invalid or expired verification token.';
}
```
- Checks if the token exists in our storage
- Prevents access with fake tokens

2. **Expiration Check:**
```php
if (time() - $token_data['created'] > 86400) {
    $error = 'Verification token has expired.';
}
```
- Tokens expire after 24 hours (86400 seconds)
- Enhances security

3. **User Interface:**
```php
<div class="email-display"><?php echo htmlspecialchars($email); ?></div>
```
- Shows the user's email address
- `htmlspecialchars()` prevents XSS attacks

### process_verification.php - The Verification Processor

**What it does:** Marks the email as verified when the user clicks the verify button.

**Key Parts:**

1. **JSON Response:**
```php
header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];
echo json_encode($response);
```
- Sends JSON response to JavaScript
- Makes it easy for the frontend to handle responses

2. **Verification Logic:**
```php
$tokens[$token]['verified'] = true;
$tokens[$token]['verified_at'] = time();
file_put_contents($file, json_encode($tokens));
```
- Marks the email as verified
- Records the verification timestamp
- Saves the updated data

## 🔒 Security Features

1. **Email Validation:** Checks for valid email format
2. **Token Security:** Uses cryptographically secure random tokens
3. **Expiration:** Tokens expire after 24 hours
4. **XSS Protection:** Uses `htmlspecialchars()` to prevent attacks
5. **Input Sanitization:** Properly handles user input

## 🎨 Design Features

1. **Responsive Design:** Works on all screen sizes
2. **Modern UI:** Clean, professional appearance
3. **User Feedback:** Loading states and success/error messages
4. **Accessibility:** Proper HTML structure and semantic elements

## 🚀 How to Use

1. **Configure:** Update email settings in `send_email.php`
2. **Upload:** Place files on your web server
3. **Test:** Visit `index.html` and test with your email
4. **Verify:** Check your email and click the verification link

## 📝 Notes

- This uses file-based storage (`tokens.json`). For production, use a database
- Gmail requires App Passwords for SMTP authentication
- Tokens expire after 24 hours for security
- The system prevents duplicate verifications

## 🛠️ Troubleshooting

**Email not sending:**
- Check Gmail App Password setup
- Verify SMTP credentials
- Check PHP error logs

**Token not working:**
- Ensure `tokens.json` is writable by the web server
- Check that the URL matches your server setup
- Verify token hasn't expired

**Page not loading:**
- Ensure PHP is properly configured
- Check file permissions
- Verify web server configuration

## 🎯 Next Steps

- Add database storage for better scalability
- Implement email rate limiting
- Add user registration system
- Create admin dashboard for managing verifications
- Add email template customization
