<?php
require_once 'session_manager.php';
require_once 'db.php';
require_once 'password_policy.php';

$error_message = '';
$success_message = '';
$token = '';
$token_valid = false;
$user_id = null;

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    // Validate token
    $stmt = $conn->prepare("SELECT user_id, expires_at FROM password_reset_tokens WHERE token = ? AND used = 0");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $token_data = $result->fetch_assoc();
        $expires_at = strtotime($token_data['expires_at']);
        
        if (time() > $expires_at) {
            $error_message = "This password reset link has expired. Please request a new one.";
        } else {
            $token_valid = true;
            $user_id = $token_data['user_id'];
        }
    } else {
        $error_message = "Invalid or expired password reset link.";
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $token = $_POST['token'];
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Validate token again
    $stmt = $conn->prepare("SELECT user_id, expires_at FROM password_reset_tokens WHERE token = ? AND used = 0");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $token_data = $result->fetch_assoc();
        $expires_at = strtotime($token_data['expires_at']);
        $user_id = $token_data['user_id'];
        
        if (time() > $expires_at) {
            $error_message = "This password reset link has expired. Please request a new one.";
        } else {
            // Get username for password policy check
            $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $user_result = $stmt->get_result();
            $user_data = $user_result->fetch_assoc();
            $username = $user_data['username'];
            
            // Validate password match
            if ($password !== $confirm_password) {
                $error_message = "Passwords do not match!";
            } else {
                // Validate password against policy
                $passwordCheck = PasswordPolicy::validatePassword($password, $username);
                if (!$passwordCheck['valid']) {
                    $error_message = "Password does not meet requirements: " . implode(", ", $passwordCheck['errors']);
                } else {
                    // Update password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $update_stmt->bind_param("si", $hashed_password, $user_id);
                    
                    if ($update_stmt->execute()) {
                        // Mark token as used
                        $token_stmt = $conn->prepare("UPDATE password_reset_tokens SET used = 1 WHERE token = ?");
                        $token_stmt->bind_param("s", $token);
                        $token_stmt->execute();
                        
                        $success_message = "Your password has been updated successfully. You can now login with your new password.";
                        $token_valid = false; // Hide the form
                    } else {
                        $error_message = "Failed to update password. Please try again.";
                    }
                }
            }
        }
    } else {
        $error_message = "Invalid or expired password reset link.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/logo.png" type="image/png" sizes="16x16">
    <title>Reset Password - CyberWise</title>
    <style>
        /* General Styles */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('assets/indexbg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6); /* Adjust opacity (0.6 = 60% darkness) */
            z-index: -1;
        }

        /* Container Styles */
        .container {
            background: rgba(0, 0, 0, 0.8);
            width: 400px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: left;
            margin: 20px 0;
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
            margin-bottom: 5px;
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
            margin-top: 10px;
        }

        button:hover {
            background: #FC6A0A;
        }

        button:disabled {
            background: #999;
            cursor: not-allowed;
        }

        /* Success and Error Messages */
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

        /* Password Requirements */
        .password-requirements {
            background: rgba(0, 0, 0, 0.5);
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 0.9em;
        }

        .password-requirements h3 {
            margin-top: 0;
            color: #FC6A0A;
        }

        /* Password label container */
        .password-label-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Password Strength Text */
        .password-strength-text {
            font-size: 0.8em;
            color: #FC6A0A;
        }

        /* Input validation styling */
        .invalid {
            border: 2px solid #ff4d4d !important;
        }

        .valid {
            border: 2px solid #00cc66 !important;
        }

        .field-message {
            font-size: 0.8em;
            margin-bottom: 15px;
            min-height: 1em;
        }

        .error-message {
            color: #ff4d4d;
        }

        .valid-message {
            color: #00cc66;
        }

        /* Responsive Design */
        @media (max-width: 450px) {
            .container {
                width: 90%;
                padding: 15px;
            }
        }

        #confirmPassword {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reset Password</h2>
        
        <?php if ($error_message): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <p class="success"><?php echo $success_message; ?></p>
        <?php endif; ?>

        <?php if ($token_valid): ?>
            <form action="reset_password.php" method="POST" id="resetForm">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                
                <div class="password-label-container">
                    <label for="password">New Password:</label>
                    <span class="password-strength-text" id="passwordStrengthText"></span>
                </div>
                <input type="password" name="password" id="password" placeholder="Enter new password" required>
                <div class="field-message" id="passwordMessage"></div>
                
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirm password" required>
                <div class="field-message" id="confirmPasswordMessage"></div>
                
                <button type="submit" name="reset_password" id="resetButton">Reset Password</button>
            </form>
        <?php else: ?>
            <?php if (!$success_message): ?>
                <p>This password reset link is invalid or has expired. Please request a new password reset.</p>
            <?php endif; ?>
            <p><a href="login.php">Back to Login</a></p>
            <p><a href="forgot_password.php">Request New Password Reset</a></p>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('resetForm');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirmPassword');
            const passwordStrengthText = document.getElementById('passwordStrengthText');
            const passwordMessage = document.getElementById('passwordMessage');
            const confirmPasswordMessage = document.getElementById('confirmPasswordMessage');
            const resetButton = document.getElementById('resetButton');
            
            // Form validation state
            let formState = {
                passwordValid: false,
                confirmPasswordValid: false
            };

            // Update button state based on form validation
            function updateResetButtonState() {
                // Follow register.php pattern - keep button enabled always
                return true;
            }

            // Password strength check
            function checkPasswordStrength(password) {
                let strength = 0;
                const messages = [];

                // Check length
                if (password.length < 8) {
                    messages.push("Password must be at least 8 characters");
                } else {
                    strength += 1;
                }

                // Check for uppercase
                if (!/[A-Z]/.test(password)) {
                    messages.push("Include at least one uppercase letter");
                } else {
                    strength += 1;
                }

                // Check for lowercase
                if (!/[a-z]/.test(password)) {
                    messages.push("Include at least one lowercase letter");
                } else {
                    strength += 1;
                }

                // Check for numbers
                if (!/[0-9]/.test(password)) {
                    messages.push("Include at least one number");
                } else {
                    strength += 1;
                }

                // Check for special characters
                if (!/[^A-Za-z0-9]/.test(password)) {
                    messages.push("Include at least one special character");
                } else {
                    strength += 1;
                }

                return {
                    score: strength,
                    messages: messages
                };
            }

            // Update password strength text only (no meter)
            function updatePasswordStrength() {
                const password = passwordInput.value;
                const strengthCheck = checkPasswordStrength(password);
                
                if (password.length === 0) {
                    passwordStrengthText.textContent = '';
                    formState.passwordValid = false;
                    updateResetButtonState();
                    return;
                }

                // Update strength text only
                if (strengthCheck.score === 0) {
                    passwordStrengthText.textContent = 'Very Weak';
                } else if (strengthCheck.score <= 2) {
                    passwordStrengthText.textContent = 'Weak';
                } else if (strengthCheck.score <= 3) {
                    passwordStrengthText.textContent = 'Medium';
                } else if (strengthCheck.score <= 4) {
                    passwordStrengthText.textContent = 'Strong';
                } else {
                    passwordStrengthText.textContent = 'Very Strong';
                }

                // Update validation message
                if (strengthCheck.messages.length > 0) {
                    passwordMessage.textContent = strengthCheck.messages[0];
                    passwordMessage.className = 'field-message error-message';
                    passwordInput.classList.add('invalid');
                    passwordInput.classList.remove('valid');
                    formState.passwordValid = false;
                } else {
                    passwordMessage.textContent = 'Password meets requirements';
                    passwordMessage.className = 'field-message valid-message';
                    passwordInput.classList.add('valid');
                    passwordInput.classList.remove('invalid');
                    formState.passwordValid = true;
                }
                
                validateConfirmPassword();
                updateResetButtonState();
            }

            // Validate password confirmation
            function validateConfirmPassword() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                
                if (confirmPassword.length === 0) {
                    confirmPasswordMessage.textContent = '';
                    confirmPasswordInput.classList.remove('valid');
                    confirmPasswordInput.classList.remove('invalid');
                    formState.confirmPasswordValid = false;
                } else if (password !== confirmPassword) {
                    confirmPasswordMessage.textContent = 'Passwords do not match';
                    confirmPasswordMessage.className = 'field-message error-message';
                    confirmPasswordInput.classList.add('invalid');
                    confirmPasswordInput.classList.remove('valid');
                    formState.confirmPasswordValid = false;
                } else {
                    confirmPasswordMessage.textContent = 'Passwords match';
                    confirmPasswordMessage.className = 'field-message valid-message';
                    confirmPasswordInput.classList.add('valid');
                    confirmPasswordInput.classList.remove('invalid');
                    formState.confirmPasswordValid = true;
                }
                
                updateResetButtonState();
                return formState.confirmPasswordValid;
            }

            // Event listeners
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    updatePasswordStrength();
                });
            }

            if (confirmPasswordInput) {
                confirmPasswordInput.addEventListener('input', validateConfirmPassword);
            }

            // Form submission validation
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Perform final validation before submitting
                    const passwordStrength = checkPasswordStrength(passwordInput.value);
                    const isPasswordValid = passwordStrength.messages.length === 0;
                    const isConfirmPasswordValid = validateConfirmPassword();
                    
                    if (!isPasswordValid || !isConfirmPasswordValid) {
                        e.preventDefault();
                        
                        // Show one comprehensive error message at the top
                        let errorMessages = [];
                        
                        if (!isPasswordValid) errorMessages.push("Password does not meet requirements");
                        if (!isConfirmPasswordValid) errorMessages.push("Passwords don't match");
                        
                        alert('Please fix the following errors:\n- ' + errorMessages.join('\n- '));
                    }
                });
            }
        });
    </script>
</body>
</html>