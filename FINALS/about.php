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
    <link rel="stylesheet" href="assets/style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: url('assets/contact.jpg') no-repeat center center fixed;
            background-size: cover;
            text-align: center;
            color: white;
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
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            text-align: center;
            background: transparent;
            margin-bottom: 180px;
            margin-top: 70px;
        }

        .container h1 {
            margin-top: 20px;
            color: #F5ECE4;
            font-size: 50px;
        }

        .container p {
            font-size: 1.4rem;
            line-height: 1.8;
            text-align: justify;
            color: #F5ECE4;
            padding-left: 50px;
            padding-right: 50px;
        }

        .team {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 30px;
        }

        strong {
            color: rgb(143, 57, 0);
        }
         
        .team-member {
            background: rgba(0, 0, 0, 0.43);
            margin: 15px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 250px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .team-member:hover {
            background: rgba(250, 207, 178, 0.94);
            color: rgb(0, 0, 0);
            transform: scale(1.1);
            box-shadow: 0 0 25px rgba(255, 111, 0, 0.8), 0 0 40px rgba(252, 106, 10, 1); /* Stronger glow */
        }

        .team-member img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 3px solid #FC6A0A;
        }

        .team-member h3 {
            margin: 10px 0 5px;
            color: rgb(255, 255, 255);
        }

        .team-member p {
            font-size: 1rem;
            color: #FC6A0A;
            text-align: center;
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
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="content">
    <div class="container">
        <h1>About CyberWise</h1>
        <p>
            &nbsp&nbsp&nbsp&nbsp&nbsp<strong><u>CyberWise</u></strong> is a platform dedicated to <strong><u>cybersecurity education</u></strong>, offering comprehensive resources for individuals and businesses to enhance their <strong><u>digital security</u></strong>. Our mission is to provide high-quality cybersecurity lessons, covering topics such as threat detection, data protection, ethical hacking, and best security practices.
        </p>
    </div>

    <h1>Our Team</h1>
    <div class="team">
        <div class="team-member">
            <img src="assets/team1.jpg" alt="Team Member">
            <h3>John Clarence Pines</h3>
            <p>BSIT-2F</p>
        </div>
        <div class="team-member">
            <img src="assets/team2.jpg" alt="Team Member">
            <h3>John Michael Relatores</h3>
            <p>BSIT-2F</p>
        </div>
        <div class="team-member">
            <img src="assets/team3.jpeg" alt="Team Member">
            <h3>Anthony Orante</h3>
            <p>BSIT-2F</p>
        </div>
        <div class="team-member">
            <img src="assets/team4.jpeg" alt="Team Member">
            <h3>John Mark Cortes</h3>
            <p>BSIT-2F</p>
        </div>
    </div>
</div>

<?php //include 'footer.php'; ?>
</body>
</html>
