<?php
require_once 'session_manager.php';
require 'db.php'; // Make sure this file contains your database connection code
// If user is logged in, destroy session and log them out
if (isset($_SESSION['user_id'])) {
    session_unset();
    session_destroy();
    header("Location: index.php"); // Redirect to public page after logout
    exit();
}
// Check for logout or timeout messages


if(isset($_SESSION['timeout_message'])) {
    $error_message = $_SESSION['timeout_message'];
    unset($_SESSION['timeout_message']);
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to check email and fetch username
    $stmt = $conn->prepare('SELECT id, username, password FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Bind the results
        $stmt->bind_result($id, $fetched_username, $hashed_password);
        $stmt->fetch();

        // Verify the password
        if (password_verify($password, $hashed_password)) {
            // Password is correct, start a session
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $fetched_username;
            $_SESSION['login_timestamp'] = time(); // Add login timestamp
            $_SESSION['last_activity'] = time(); // Set initial last activity time
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error_message = 'Invalid email or password.';
        }
    } else {
        $error_message = 'Invalid email or password.';
    }

    $stmt->close();
    $conn->close();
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
    background: rgba(0, 0, 0, 0.6); /* Adjust opacity (0.6 = 60% darkness) */
    z-index: -1;
}

/* Header */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background-color: #1d1d1d;
}

section h1 {
    font-size: 3em;
    margin-bottom: 10px;
}

/* Navigation Menu */
nav ul {
    list-style: none;
    display: flex;
    gap: 15px;
    padding: 0;
}

nav ul li {
    display: inline-block;
}

/* Navigation Button Styles */
nav ul li .hbutton {
    background: #FC6A0A;
    padding: 10px 20px;
    border-radius: 5px;
    color: #292929;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s ease, color 0.3s ease;
}

.hbutton:hover {
    background: #FC6A0A;
    color: #F5ECE4;
}

/* Main Content */
main {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 80vh;
}

/* Floating Animation */
.content {
    animation: float 3s infinite ease-in-out;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

.section h1 {
    font-size: 3em;
    margin-bottom: 10px;
}

/* Container Styles */
.container {
    background: rgba(0, 0, 0, 0.8);
    width: 350px;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
    margin: 110px auto;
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
    margin-right: 15px;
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

/* Responsive Design */
@media (max-width: 400px) {
    .container {
        width: 90%;
        padding: 15px;
    }
}

.register-form {
    padding: 10px;
    padding-left: 10px;
}

.login-form {
    padding: 10px;
}
.marginForForgotPass{
    margin-bottom: 40px;
}
    </style>
    
</head>
<body>
    
    <div class="container">
        <h2>Welcome to CyberWise, Log In to Get Started</h2>

        <?php if (isset($error_message)): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>
        
        <?php if (isset($success_message)): ?>
            <p class="success"><?php echo $success_message; ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST" class="login-form">
            <label for="email">Email:</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label for="password">Password:</label>
            <input type="password" name="password" placeholder="Enter password" required>

            <button type="submit" name="login">Login</button>
        </form>

        <p class="marginForForgotPass">
            <a href="forgot_password.php" style="text-decoration: underline;">Forgot Password?</a>
        </p>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
        <p>Go back to <a href="index.php">Home?</a></p>
    </div>
    
</body>
</html>