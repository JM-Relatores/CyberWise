<?php
require_once 'session_manager.php';
require_once 'config.php'; // Move this here to ensure config is loaded first
require_once 'db.php';
require_once 'email_service.php';

$error_message = '';
$success_message = '';

// Turn off display of PHP errors to website visitors
ini_set('display_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
// Removed specific error_log file path to use default PHP error log

// Initialize email service AFTER config is loaded
$emailService = new EmailService();

// Test the connection and log the result (invisible to user)
$testResult = $emailService->testConnection();
error_log("[Password Reset] SMTP Connection Test: " . ($testResult['success'] ? 'SUCCESS' : 'FAILED'));
if (!$testResult['success']) {
    error_log("[Password Reset] Connection Error: " . $testResult['error']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } else {
        // Check if email exists in database
        $stmt = $conn->prepare("SELECT id, username FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            // Don't reveal that email doesn't exist for security reasons
            $success_message = "If your email exists in our system, you will receive a password reset link shortly.";
        } else {
            $user = $result->fetch_assoc();
            $user_id = $user['id'];
            $username = $user['username'];
            
            // Generate a secure token
            $token = bin2hex(random_bytes(32)); // 64 characters
            $expires = date('Y-m-d H:i:s', time() + 3600); // Token expires in 1 hour
            
            // Store token in database
            $stmt = $conn->prepare("INSERT INTO password_reset_tokens (user_id, token, expires_at) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $token, $expires);
            
            if ($stmt->execute()) {
                // Get base URL from config
                $baseUrl = isset($config['SITE_URL']) ? $config['SITE_URL'] : "http://" . $_SERVER['HTTP_HOST'];
                
                // Create reset link
                $reset_link = $baseUrl . "/reset_password.php?token=" . $token;
                
                // Enhanced logging for debugging
                error_log("[Password Reset] Attempting to send reset email to $email");
                error_log("[Password Reset] Reset link: $reset_link");
                
                // Log SMTP configuration again before sending
                error_log("[Password Reset Config] SMTP Host: " . $emailService->getDebugConfig('host'));
                error_log("[Password Reset Config] SMTP Username exists: " . 
                          ($emailService->getDebugConfig('username') ? 'Yes' : 'No'));
                error_log("[Password Reset Config] SMTP Password exists: " . 
                          ($emailService->getDebugConfig('password') ? 'Yes' : 'No'));
                
                // Use EmailService to send the reset link
                $result = $emailService->sendPasswordResetEmail($email, $username, $reset_link);
                
                // Log the email sending attempt with detailed info
                if ($result['success']) {
                    error_log("[Password Reset] Reset email successfully sent to $email");
                } else {
                    error_log("[Password Reset Error] Failed to send email to $email: " . $result['error']);
                }
                
                // Always show success message regardless of email delivery status
                $success_message = "If your email exists in our system, you will receive a password reset link shortly.";
            } else {
                $error_message = "An error occurred. Please try again later.";
                error_log("[Password Reset Error] Failed to store token in database: " . $stmt->error);
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/logo.png" type="image/png" sizes="16x16">
    <title>Forgot Password - CyberWise</title>
    <style>
        /* Reset & General Styles */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('assets/indexbg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            text-align: center;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }

        /* Container Styles */
        .container {
            background: rgba(0, 0, 0, 0.8);
            width: 350px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            margin: 150px auto;
            text-align: left;
        }

        /* Heading */
        .container h2 {
            text-align: center;
            color: #FC6A0A;
        }

        /* Form Styling */
        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin: 10px 0 5px;
        }

        input {
            padding: 10px;
            border: none;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
            width: 95%;
            background: rgba(253, 253, 253, 0.73);
        }

        /* Button Styling */
        button {
            background: #E74504;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
            width: 101%;
        }

        button:hover {
            background: #FC6A0A;
        }

        /* Message Styles */
        .error {
            background: rgba(255, 0, 0, 0.7);
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 15px;
        }

        .success {
            background: rgba(0, 128, 0, 0.7);
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 15px;
        }

        /* Style links inside success messages */
        .success a {
            color: #FFFFFF;
            font-weight: bold;
            text-decoration: underline;
        }

        .success a:hover {
            color: #F0F0F0;
        }

        /* Links */
        p {
            text-align: center;
            margin-top: 10px;
        }

        p a {
            color: #FC6A0A;
            font-weight: bold;
            text-decoration: none;
        }

        p a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 400px) {
            .container {
                width: 90%;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        
        <?php if ($error_message): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <p class="success"><?php echo $success_message; ?></p>
        <?php endif; ?>

        <form action="forgot_password.php" method="POST">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>
            
            <button type="submit">Reset Password</button>
        </form>
        
        <p><a href="login.php">Back to Login</a></p>
    </div>
</body>
</html>