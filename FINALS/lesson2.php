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
    <input type="hidden" name="lesson" value="lesson2.php">
    <input type="hidden" name="title" value="Lesson 2: Cybersecurity Threats">
    <a href="download_pdf.php?lesson=lesson2.php&title=<?php echo urlencode('Lesson 2: Cybersecurity Threats'); ?>" 
       target="_blank" 
       class="download-btn" 
       style="display: inline-block; text-decoration: none;">
        Download PDF
    </a>
</form>

<div class="content">
    <div class="container">
        <h1>Lesson 2: Cybersecurity Threats</h1>
        <p>Understanding the various threats in the cybersecurity landscape.</p>

        <div class="lesson-content">
            <h2>Introduction</h2>
            <p>In this lesson, we will explore the different types of cybersecurity threats that organizations and individuals may encounter. Understanding these threats is crucial for developing effective defense strategies.</p>
            <img src="assets/lesson2.jpg" style="width: 300px; height: 200px; margin-top: 20px; margin-bottom: 20px;">

            <h2>Types of Cybersecurity Threats</h2>
            <ul>
                <li><strong>Malware:</strong> Malicious software designed to disrupt, damage, or gain unauthorized access to computer systems.</li>
                <li><strong>Phishing:</strong> Fraudulent attempts to obtain sensitive information by disguising as a trustworthy entity.</li>
                <li><strong>Denial-of-Service (DoS) Attacks:</strong> Attacks aimed at disrupting the availability of a system or network by overwhelming it with traffic.</li>
                <li><strong>Man-in-the-Middle (MitM) Attacks:</strong> Attacks where an attacker intercepts and relays communications between two parties.</li>
                <li><strong>Ransomware:</strong> A type of malware that encrypts a victim's data and demands payment for the decryption key.</li>
                <li><strong>Advanced Persistent Threats (APTs):</strong> Prolonged and targeted attacks where an intruder gains access to a network and remains undetected for an extended period.</li>
            </ul>

            <h2>Threat Actors</h2>
            <ul>
                <li><strong>Insiders:</strong> Employees or individuals with access to systems who may cause harm intentionally or unintentionally.</li>
                <li><strong>Outsiders:</strong> Hackers, cybercriminals, or other external entities attempting to gain unauthorized access.</li>
                <li><strong>Formal Entities:</strong> Competitors, nation-states, or hacktivist groups conducting cyber operations.</li>
                <li><strong>Intelligence Gatherers:</strong> Entities engaged in cyber espionage to gather sensitive data.</li>
                <li><strong>Technology:</strong> Free-running bots and artificial intelligence, which could be part of any of the above.</li>
            </ul>

            <h2>Risk Management Process</h2>
            <ul>
                <li><strong>Information Security Risk:</strong> Potential adverse impacts that result from the possibility of unauthorized access, use, disclosure, disruption, modification, or destruction of information and/or information systems.</li>
                <li><strong>Risk Management Terminology:</strong>
                    <ul>
                        <li><strong>Asset:</strong> Something in need of protection.</li>
                        <li><strong>Vulnerability:</strong> A gap or weakness in protection efforts.</li>
                        <li><strong>Threat:</strong> Something or someone that aims to exploit a vulnerability.</li>
                    </ul>
                </li>
                <li><strong>Risk Assessment:</strong> The process of identifying, estimating, and prioritizing risks to an organization’s operations, assets, individuals, other organizations, and even the nation.</li>
                <li><strong>Risk Treatment:</strong> Making decisions about the best actions to take regarding identified and prioritized risk.
                    <ul>
                        <li><strong>Avoidance:</strong> Attempting to eliminate the risk entirely.</li>
                        <li><strong>Acceptance:</strong> Taking no action to reduce the likelihood of a risk occurring.</li>
                        <li><strong>Mitigation:</strong> Taking actions to prevent or reduce the possibility of a risk event or its impact.</li>
                        <li><strong>Risk Transference:</strong> Passing the risk to another party who will accept the financial impact of the harm resulting from a risk being realized.</li>
                    </ul>
                </li>
            </ul>

            <h2>Conclusion</h2>
            <p>By understanding the various cybersecurity threats, we can better prepare ourselves to defend against them and protect our valuable assets.</p>
        </div>

        <div class="button-container">
            <a href="lesson1.php" class="btn">Previous Lesson</a>
            <a href="quiz2.php" class="btn">Take Quiz</a>
            <a href="lesson3.php" class="btn">Next Lesson</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
