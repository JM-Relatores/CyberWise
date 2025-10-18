<?php
require_once 'session_manager.php';
require 'db.php';
require_once 'password_policy.php';

// User Registration
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validate password match
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: register.php");
        exit();
    }

    // Validate password against policy
    $passwordCheck = PasswordPolicy::validatePassword($password, $username);
    if (!$passwordCheck['valid']) {
        $_SESSION['error'] = "Password does not meet requirements: " . implode(", ", $passwordCheck['errors']);
        header("Location: register.php");
        exit();
    }

    // Check if username already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Username already exists. Please choose another.";
        header("Location: register.php");
        exit();
    }
    $stmt->close();

    // Check if email already exists - THIS IS THE CRITICAL FIX
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Email already registered. Please use another email or login.";
        header("Location: register.php");
        exit();
    }
    $stmt->close();

    // All validation passed, proceed with registration
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registration successful! You can now log in.";
        header("Location: login.php");
    } else {
        $_SESSION['error'] = "Registration failed. Try again.";
        header("Location: register.php");
    }

    $stmt->close();
}

// User Login
if (isset($_POST['login'])) {
    $username = trim($_POST['email']); // Email is used for login in login.php
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id, $fetched_username, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // Password correct, set session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $fetched_username;
            $_SESSION['login_timestamp'] = time();
            $_SESSION['last_activity'] = time();
            $_SESSION['browser_fingerprint'] = $_SERVER['HTTP_USER_AGENT'];

            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "Incorrect password.";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Email not found.";
        header("Location: login.php");
        exit();
    }

    $stmt->close();
}

// User Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php?logout=success");
    exit();
}
?>