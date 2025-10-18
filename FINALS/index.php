<?php
require_once 'session_manager.php';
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
    position: relative;
}

/*footer*/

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


/* Main Content Layout */
.container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
}

/* Floating Text */
.content {
    width: 50%;
    text-align: left;
    animation: float 3s infinite ease-in-out;
}
/* Floating Image */
.image {
    width: 50%;
    text-align: right;
}

.image img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    animation: float 3s infinite ease-in-out; /* Floating effect */
}

/* Floating Animation */
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

/* CTA Button */
.cta-button {
    background-color: #FC6A0A;
    color: white;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    border-radius: 5px;
    transition: background 0.3s ease;
}

.cta-button:hover {
    background-color:rgb(18, 11, 7);
}

    </style>

</head>
<body>
    <?php include 'header.php'?>
    <main>
        <div class="container">
            <div class="content">
                <h1><span>BUILDING A</span> <br> SECURE FUTURE</h1>
                <p>Strategies for Effective Cyber Defense</p>
                <a href="login.php" class="hbutton">
                    <button class="cta-button">Learn More</button>
                </a>
            </div>
            <div class="image">
                <img src="assets/lockIcon.png" alt="Secure Lock">
            </div>
        </div>
    </main>

</body>
</html>
