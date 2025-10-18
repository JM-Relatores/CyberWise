<?php 
require_once 'session_manager.php';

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
            background-color: #0A0831;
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
            background: rgba(0, 0, 0, 0.8);
            z-index: -1;
        }

        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .download-btn {
        position: absolute;
        top: -35px;
        background-color: #FC6A0A;
        color: white;
        padding: 10px 15px;
        font-size: 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        z-index: 2000;  /* Ensure no other element has a higher z-index */
        right: 10px;
    }

        .download-btn:hover {
            background-color: rgb(211, 37, 6);
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(252, 106, 10, 0.8);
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
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            background: transparent;
        }

        .container h1 {
            margin-top: -20px;
            color: #F5ECE4;
            font-size: 50px;
        }

        .container p {
            color: #F5ECE4;
            font-size: 20px;
        }

        .lesson-content {
            text-align: left;
            color: #F5ECE4;
            font-size: 1.1rem;
            line-height: 1.6;
            margin: 20px auto;
        }

        .lesson-content h2 {
            color: #FC6A0A;
            font-size: 1.5rem;
            margin-bottom: 10px;
            margin-top: 70px;
        }

        .lesson-content ul {
            list-style: disc;
            padding-left: 20px;
            margin: 10px 0;
        }

        .lesson-content ul li {
            margin: 5px 0;
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: #FC6A0A;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1rem;
            transition: 0.3s;
            box-shadow: 0 0 15px rgba(252, 106, 10, 0.6);
        }

        .btn:hover {
            background: rgb(211, 37, 6);
            color: #F5ECE4;
            transform: scale(1.1);
            box-shadow: 0 0 25px rgba(252, 106, 10, 1), 0 0 40px rgba(252, 106, 10, 0.8);
        }

        @media (max-width: 768px) {
            .container {
                width: 90%;
            }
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
<?php include 'searchbar.php'; ?>
<form action="download_pdf.php" method="post" style="position: relative;">
    <input type="hidden" name="lesson" value="lesson6.php">
    <input type="hidden" name="title" value="Lesson 6: Security Operations">
    <a href="download_pdf.php?lesson=lesson6.php&title=<?php echo urlencode('Lesson 6: Security Operations'); ?>" 
       target="_blank" 
       class="download-btn" 
       style="display: inline-block; text-decoration: none;">
        Download PDF
    </a>
</form>

<div class="content">
    <div class="container">
        <h1>Lesson 6: Security Operations</h1>
        <p>Delving into advanced security operations and practices.</p>

        <div class="lesson-content">
            <h2>Data Security</h2>
            <img src="assets/lesson6.jpg" style="width: 300px; height: 200px; margin-top: 20px; margin-bottom: 20px;">


            <p>Data security focuses on protecting data from unauthorized access, corruption, or loss. Common methods include:</p>
            <ul>
                <li><strong>Encryption:</strong> Secures data by encoding it so that only authorized parties can read it.</li>
                <li><strong>Access Controls:</strong> Restrict access to data based on user roles and permissions.</li>
                <li><strong>Data Masking:</strong> Conceals sensitive data to protect it from unauthorized access.</li>
            </ul>

            <h2>System Hardening</h2>
            <p>System hardening involves strengthening security measures to minimize vulnerabilities. This includes:</p>
            <ul>
                <li><strong>Patch Management:</strong> Regularly updating software to fix security vulnerabilities.</li>
                <li><strong>Disabling Unnecessary Services:</strong> Reducing attack surfaces by turning off unused features.</li>
                <li><strong>Secure Configurations:</strong> Applying best practices for operating system and application security settings.</li>
            </ul>

            <h2>Best Practice Security Policies</h2>
            <p>Organizations should establish policies to enforce security best practices, including:</p>
            <ul>
                <li><strong>Acceptable Use Policies (AUP):</strong> Defines how employees should use company resources securely.</li>
                <li><strong>Password Policies:</strong> Specifies requirements for creating strong passwords and periodic changes.</li>
                <li><strong>Incident Response Plans:</strong> Provides guidelines for responding to security breaches and cyber incidents.</li>
            </ul>

            <h2>Security Awareness Training</h2>
            <p>Security awareness training helps individuals recognize and respond to cyber threats. Key topics include:</p>
            <ul>
                <li><strong>Phishing Recognition:</strong> Identifying fraudulent emails and social engineering attacks.</li>
                <li><strong>Secure Password Practices:</strong> Using strong, unique passwords and enabling multi-factor authentication.</li>
                <li><strong>Safe Browsing Habits:</strong> Avoiding malicious websites and downloading files from trusted sources.</li>
            </ul>
        </div>

        <div class="button-container">
            <a href="lesson5.php" class="btn">Previous Lesson</a>
            <a href="quiz6.php" class="btn">Take Quiz</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
