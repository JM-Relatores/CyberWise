<?php
require_once 'session_manager.php';
require_once 'password_policy.php';
// If user is logged in, destroy session and log them out
if (isset($_SESSION['user_id'])) {
    session_unset();
    session_destroy();
    header("Location: index.php"); // Redirect to public page after logout
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/logo.png" type="image/png" sizes="16x16">
    <title>CyberWise</title>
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

        /* Register Link */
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

        .password-requirements ul {
            padding-left: 20px;
            margin-bottom: 5px;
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
            /* Removed text-align: right; */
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

        .checking-message {
            color: #ffcc00;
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
        <h2>Sign Up</h2>

        <?php
        if (isset($_SESSION['error'])) {
            echo "<p class='error'>" . $_SESSION['error'] . "</p>";
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo "<p class='success'>" . $_SESSION['success'] . "</p>";
            unset($_SESSION['success']);
        }
        ?>

        <!--<div class="password-requirements">
            <h3>Password Requirements</h3>
            <?php //echo PasswordPolicy::getPasswordRequirements(); ?>
        </div> -->

        <form action="auth.php" method="POST" class="register-form" id="registrationForm">
            <label for="username">Name:</label>
            <input type="text" name="username" id="username" placeholder="Set name" required>
            <div class="field-message" id="usernameMessage"></div>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" placeholder="Enter email" required>
            <div class="field-message" id="emailMessage"></div>
            
            <div class="password-label-container">
                <label for="password">Password:</label>
                <span class="password-strength-text" id="passwordStrengthText"></span>
            </div>
            <input type="password" name="password" id="password" placeholder="Set password" required>
            <div class="field-message" id="passwordMessage"></div>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirm password" required>
            <div class="field-message" id="confirmPasswordMessage"></div>

            <button type="submit" name="register" id="registerButton">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registrationForm');
            const usernameInput = document.getElementById('username');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirmPassword');
            const passwordStrengthText = document.getElementById('passwordStrengthText');
            const usernameMessage = document.getElementById('usernameMessage');
            const emailMessage = document.getElementById('emailMessage');
            const passwordMessage = document.getElementById('passwordMessage');
            const confirmPasswordMessage = document.getElementById('confirmPasswordMessage');
            const registerButton = document.getElementById('registerButton');
            
            // Form validation state
            let formState = {
                usernameValid: false,
                emailValid: false,
                emailChecked: false,
                passwordValid: false,
                confirmPasswordValid: false
            };

            // Update button state based on form validation
            function updateRegisterButtonState() {
                // Button is always enabled by default
                // This function now only tracks form validation state but doesn't disable the button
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
                    updateRegisterButtonState();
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
                
                updateRegisterButtonState();
            }

            // Validate email
            function validateEmail() {
                const email = emailInput.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if (!emailRegex.test(email)) {
                    emailMessage.textContent = 'Please enter a valid email address';
                    emailMessage.className = 'field-message error-message';
                    emailInput.classList.add('invalid');
                    emailInput.classList.remove('valid');
                    formState.emailValid = false;
                    formState.emailChecked = true;
                    updateRegisterButtonState();
                    return false;
                } else {
                    // Check if email already exists in database
                    if (email.length > 0) {
                        // Show "checking..." message
                        emailMessage.textContent = 'Checking email...';
                        emailMessage.className = 'field-message checking-message';
                        formState.emailChecked = false;
                        updateRegisterButtonState();
                        
                        // Create form data
                        const formData = new FormData();
                        formData.append('email', email);
                        
                        // Send AJAX request
                        fetch('check_email_exist.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            formState.emailChecked = true;
                            if (data.valid) {
                                emailMessage.textContent = 'Email available';
                                emailMessage.className = 'field-message valid-message';
                                emailInput.classList.add('valid');
                                emailInput.classList.remove('invalid');
                                formState.emailValid = true;
                            } else {
                                emailMessage.textContent = data.message;
                                emailMessage.className = 'field-message error-message';
                                emailInput.classList.add('invalid');
                                emailInput.classList.remove('valid');
                                formState.emailValid = false;
                            }
                            updateRegisterButtonState();
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            emailMessage.textContent = 'Unable to verify email';
                            emailMessage.className = 'field-message error-message';
                            formState.emailChecked = true;
                            formState.emailValid = false;
                            updateRegisterButtonState();
                        });
                    }
                    return true;
                }
            }

            // Validate username
            function validateUsername() {
                const username = usernameInput.value.trim();
                
                if (username.length < 3) {
                    usernameMessage.textContent = 'Name must be at least 3 characters';
                    usernameMessage.className = 'field-message error-message';
                    usernameInput.classList.add('invalid');
                    usernameInput.classList.remove('valid');
                    formState.usernameValid = false;
                } else {
                    usernameMessage.textContent = 'Name valid';
                    usernameMessage.className = 'field-message valid-message';
                    usernameInput.classList.add('valid');
                    usernameInput.classList.remove('invalid');
                    formState.usernameValid = true;
                }
                
                updateRegisterButtonState();
                return formState.usernameValid;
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
                
                updateRegisterButtonState();
                return formState.confirmPasswordValid;
            }

            // Event listeners
            passwordInput.addEventListener('input', function() {
                updatePasswordStrength();
                validateConfirmPassword();
            });

            confirmPasswordInput.addEventListener('input', validateConfirmPassword);
            usernameInput.addEventListener('input', validateUsername);
            emailInput.addEventListener('input', validateEmail);
            
            // Add blur event to force validation when focusing away
            emailInput.addEventListener('blur', validateEmail);
            usernameInput.addEventListener('blur', validateUsername);

            // Form submission validation
            form.addEventListener('submit', function(e) {
                // Perform final validation before submitting
                const isUsernameValid = validateUsername();
                const isEmailValid = formState.emailValid && formState.emailChecked;
                const passwordStrength = checkPasswordStrength(passwordInput.value);
                const isPasswordValid = passwordStrength.messages.length === 0;
                const isConfirmPasswordValid = validateConfirmPassword();
                
                if (!isUsernameValid || !isEmailValid || !isPasswordValid || !isConfirmPasswordValid) {
                    e.preventDefault();
                    
                    // Show one comprehensive error message at the top
                    let errorMessages = [];
                    
                    if (!isUsernameValid) errorMessages.push("Invalid name");
                    if (!isEmailValid) errorMessages.push("Invalid or already registered email address");
                    if (!isPasswordValid) errorMessages.push("Password does not meet requirements");
                    if (!isConfirmPasswordValid) errorMessages.push("Passwords don't match");
                    
                    alert('Please fix the following errors:\n- ' + errorMessages.join('\n- '));
                }
            });
        });
    </script>
</body>
</html>