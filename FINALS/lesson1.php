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


        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding-top: 100px; /* Padding to account for fixed header and search bar */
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
<div class="search-bar-container">
<form action="download_pdf.php" method="post" style="position: relative;">
    <input type="hidden" name="lesson" value="lesson1.php">
    <input type="hidden" name="title" value="Lesson 1: Security Principles">
   <a href="download_pdf.php?lesson=lesson1.php&title=<?php echo urlencode('Lesson 1: Security Principles'); ?>" 
       target="_blank" 
       class="download-btn" 
       style="display: inline-block; text-decoration: none;">
        Download PDF
    </a>
</form>


</div>
<div class="content">
    <div class="container">
        <h1>Lesson 1: Security Principles</h1>
        <p>Understanding the fundamental principles of cybersecurity.</p>

        <div class="lesson-content" id="lessonContent">
            <h2>Introduction</h2>
            <p>In this lesson, we will cover the basic principles that form the foundation of cybersecurity. These principles guide the design, implementation, and management of secure systems.</p>

            <h2>Security Principles</h2>
            <ul>
                <li><strong>Confidentiality:</strong> Ensuring that information is accessible only to those authorized to have access.</li>
                <li><strong>Integrity:</strong> Safeguarding the accuracy and completeness of information and processing methods.</li>
                <li><strong>Availability:</strong> Ensuring that authorized users have access to information and associated assets when required.</li>
                <li><strong>Authentication:</strong> Verifying the identity of users, devices, or other entities in a system.</li>
                <li><strong>Authorization:</strong> Granting or denying access rights to resources.</li>
                <li><strong>Non-repudiation:</strong> Ensuring that actions or transactions cannot be denied after they have occurred.</li>
            </ul>

            <h2>Security Concepts of Information Assurance</h2>
            <img src="assets/lesson1.jpg" style="width: 300px; height: 300px; margin-top: 20px; margin-bottom: 20px;">

            <ul>
                <li><strong>Confidentiality:</strong> Protecting sensitive information using encryption and access controls.
                    <ul>
                        <li><strong>Personally Identifiable Information (PII):</strong> Data about an individual that could be used to identify them.</li>
                        <li><strong>Protected Health Information (PHI):</strong> Information regarding one’s health status.</li>
                        <li><strong>Classified or Sensitive Information:</strong> Includes trade secrets, research, business plans, and intellectual property.</li>
                    </ul>
                </li>
                <li><strong>Integrity:</strong> Ensuring data remains accurate and unaltered with techniques like hashing and digital signatures.
                    <ul>
                        <li><strong>Data Integrity:</strong> The property that data has not been altered in an unauthorized manner.</li>
                        <li><strong>System Integrity:</strong> The quality that the system performs its intended function in an unimpaired manner, free from unauthorized manipulation.</li>
                    </ul>
                </li>
                <li><strong>Availability:</strong> Making information and systems accessible when needed through redundancy, maintenance, and failover systems.
                    <ul>
                        <li>Defined as (1) timely and reliable access to information and the ability to use it, and (2) for authorized users, timely and reliable access to data and information services.</li>
                    </ul>
                </li>
            </ul>

            <h2>Authentication</h2>
            <ul>
                <li><strong>The process of verifying or proving the user’s identification.</strong>
                    <ul>
                        <li>Something you know: Passwords or passphrases.</li>
                        <li>Something you have: Tokens, memory cards, smart cards.</li>
                        <li>Something you are: Biometrics, measurable characteristics.</li>
                    </ul>
                </li>
                <li><strong>Types of Authentication:</strong>
                    <ul>
                        <li>Single-Factor Authentication (SFA)</li>
                        <li>Multi-Factor Authentication (MFA)</li>
                    </ul>
                </li>
            </ul>

            <h2>Non-repudiation</h2>
            <p>Legal term defined as the protection against an individual falsely denying having performed a particular action.</p>

            <h2>Privacy</h2>
            <p>The right of an individual to control the distribution of information about themselves.
                <ul>
                    <li><strong>Example of laws governing privacy:</strong> General Data Protection Regulation (GDPR).</li>
                </ul>
            </p>

            <h2>Conclusion</h2>
            <p>By understanding and applying these security principles, we can create robust systems that protect against various cyber threats.</p>
        </div>

        <div class="button-container">
            <a href="quiz1.php" class="btn">Take Quiz</a>
            <a href="lesson2.php" class="btn">Next Lesson</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
