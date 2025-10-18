<?php 
require_once 'session_manager.php';
session_regenerate_id(true);
// Check if user is not logged in
if(!isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to login page
    header("Location: login.php");
    exit(); // Stop further execution
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/logo.png" type="image/png" sizes="16x16">
    <title>CyberWise</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: url('assets/dashboardbg.jpg') no-repeat center center fixed;
            background-size: cover;
            text-align: center;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: -1;
        }

        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding-top: 80px; /* Padding to account for fixed header */
        }

        .container {
            width: 80%;
            margin: 50px auto;
            background: transparent;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .banner {
            width: 100%;
            height: 200px;
            background: url('banner.jpg') no-repeat center center/cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .container h1 {
            margin-top: -20px;
            color: #FC6A0A;
            font-size: 50px;
        }

        .container p {
            color: rgb(255, 255, 255);
            font-size: 20px;
        }

        .container a, .btn {
            background: #FC6A0A;
            padding: 12px 25px;
            border-radius: 10px;
            color: rgb(255, 255, 255);
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: 0.2s ease-in-out;
            box-shadow: 0 0 15px rgba(252, 106, 10, 0.6);
        }

        .container a:hover, .btn:hover {
            background: rgb(211, 37, 6);
            color: #F5ECE4;
            transform: scale(1.1);
            box-shadow: 0 0 25px rgba(252, 106, 10, 1), 0 0 40px rgba(252, 106, 10, 0.8);
        }

        footer {
            background: rgb(10, 8, 49);
            color: white;
            padding: 20px 0;
            text-align: center;
            width: 100%;
        }

        .footer-container {
            width: 100%;
            text-align: center;
        }

        .footer-links a {
            color: #FC6A0A;
            font-weight: bold;
            text-decoration: none;
            margin-left: 70px;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        .footer-container p {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px 0;
            padding: 0 50px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="content">
        <div class="container">
            <h1>Welcome to CyberWise Learning Platform</h1>
            <p>Enhance your knowledge of cybersecurity threats, solutions, and best practices.</p>
            <a href="lessons.php" class="btn">Start Learning</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
