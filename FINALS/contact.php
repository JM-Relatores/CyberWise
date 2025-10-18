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
    <!-- Removed external stylesheet link -->

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            background: url('assets/contact.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .contact-container {
            display: flex;
            width: 800px;
            height: 430px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            background: transparent;
            padding: 20px;
        }

        .contact-form {
            flex: 1;
            padding: 30px;
        }

        .contact-form h2 {
            margin-bottom: 20px;
            text-align: center;
            color: black;
        }

        .contact-form input, .contact-form textarea {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            resize: none;
        }

        .contact-form button {
            background: #FC6A0A;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            width: 96%;
        }

        .contact-form button:hover {
            background: #0056b3;
        }

        .contact-info {
            flex: 1;
            background: rgba(106, 106, 106, 0.72);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .contact-info h3 {
            color: rgb(0, 0, 0);
            margin-bottom: 20px;
            padding-top: 20px;
            font-weight: bold;
        }

        .contact-info p {
            margin: 10px 0;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .social-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .social-item img {
            width: 40px;
            height: 40px;
            transition: transform 0.3s ease-in-out;
        }

        .social-item img.twi {
            margin-top: 7px;
            width: 35px;
            height: 25px;
            transition: transform 0.3s ease-in-out;
        }

        .social-item img:hover {
            transform: scale(1.1);
        }

        .twitter_p {
            margin-top: 14px !important;
        }

        .social-item p {
            margin-top: 5px;
            font-size: 14px;
            color: white;
            text-align: center;
            font-weight: bold;
        }

        footer {
            background: rgb(10, 8, 49);
            color: white;
            padding: 20px 0;
            text-align: center;
            width: 100%;
            margin-top: auto; /* Ensures footer is at the bottom */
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
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="content">
        <div class="contact-container">
            <div class="contact-form">
                <h2>Get in touch</h2>
                <form action="https://api.web3forms.com/submit" method="POST">
                    <input type="hidden" name="access_key" value="73b59582-c70b-4c71-aeac-97afaf94e42b">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <textarea name="message" placeholder="Your Message" rows="7" required></textarea>
                    <button type="submit">Send Message</button>
                </form>
            </div>
            <div class="contact-info">
                <h3>Contact us</h3>
                <p><strong>Address:</strong> Camarines Sur Polytechnic Colleges</p>
                <p><strong>Phone:</strong> 09468347250</p>
                <p><strong>Email:</strong> cyberwise.2024.2025@gmail.com</p>

                <!-- Social Media Icons -->
                <h3>Can also contact in</h3>
                <div class="social-icons">
                    <div class="social-item">
                        <a href="https://www.facebook.com/profile.php?id=61576626508166" target="_blank"><img src="assets/facebook.png" alt="Facebook"></a>
                        <p>Facebook</p>
                    </div>
                    <div class="social-item">
                        <a href="https://www.instagram.com/cybe.rwise?igsh=YjBscnd0dm1mYXQw" target="_blank"><img src="assets/instagram.png" alt="Instagram"></a>
                        <p>Instagram</p>
                    </div>
                    <div class="social-item">
                        <a href="https://x.com/2025Cyberwise?t=NvX5Sj0krGXLh7WQ2EvGQw&s=09" target="_blank"><img src="assets/twitter.png" alt="Twitter" class="twi"></a>
                        <p class="twitter_p">Twitter</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php //include 'footer.php'; ?>
</body>
</html>
