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
    <input type="hidden" name="lesson" value="lesson5.php">
    <input type="hidden" name="title" value="Lesson 5: Network Security">
    <a href="download_pdf.php?lesson=lesson5.php&title=<?php echo urlencode('Lesson 5: Network Security'); ?>" 
       target="_blank" 
       class="download-btn" 
       style="display: inline-block; text-decoration: none;">
        Download PDF
    </a>
</form>

<div class="content">
    <div class="container">
        <h1>Lesson 5: Network Security</h1>
        <p>Understanding network security concepts and practices.</p>

        <div class="lesson-content">
            <h2>Computer Networking</h2>
            <img src="assets/lesson5.jpg" style="width: 300px; height: 200px; margin-top: 20px; margin-bottom: 20px;">
            <p>Understanding computer networking involves knowing how devices connect and communicate over a network. This includes concepts like IP addresses, subnets, and network protocols.</p>

            <h2>Network Threats and Attacks</h2>
            <p>Networks are vulnerable to various threats that can compromise data and system availability. Here are some common network threats:</p>
            <ul>
                <li><strong>Denial-of-Service (DoS) and Distributed Denial-of-Service (DDoS) Attacks:</strong> Overloading a network with excessive traffic to disrupt services.</li>
                <li><strong>Man-in-the-Middle (MitM) Attacks:</strong> Intercepting communication between two parties to steal or manipulate data.</li>
                <li><strong>Packet Sniffing:</strong> Capturing data packets traveling over a network to extract sensitive information.</li>
                <li><strong>SQL Injection:</strong> Exploiting vulnerabilities in web applications to manipulate database queries.</li>
                <li><strong>Malware Propagation:</strong> Spreading malicious software through networked systems.</li>
            </ul>

            <h2>Network Security Infrastructure</h2>
            <p>Implementing strong network security measures can help protect against cyber threats. These include:</p>
            <ul>
                <li><strong>Firewalls:</strong> Hardware or software-based security systems that monitor and control incoming and outgoing network traffic.</li>
                <li><strong>Intrusion Detection and Prevention Systems (IDS/IPS):</strong> Systems that detect and prevent unauthorized access attempts.</li>
                <li><strong>Virtual Private Networks (VPNs):</strong> Secure encrypted tunnels that protect data transmission over untrusted networks.</li>
                <li><strong>Secure Wi-Fi Configurations:</strong> Using WPA3 encryption, strong passwords, and hiding SSIDs to prevent unauthorized access.</li>
                <li><strong>Network Access Control (NAC):</strong> Ensuring that only authorized devices can connect to a network.</li>
            </ul>
        </div>

        <div class="button-container">
            <a href="lesson4.php" class="btn">Previous Lesson</a>
            <a href="quiz5.php" class="btn">Take Quiz</a>
            <a href="lesson6.php" class="btn">Next Lesson</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
