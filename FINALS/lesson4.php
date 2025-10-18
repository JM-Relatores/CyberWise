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
    <input type="hidden" name="lesson" value="lesson4.php">
    <input type="hidden" name="title" value="Lesson 4: Access Control Concepts">
    <a href="download_pdf.php?lesson=lesson4.php&title=<?php echo urlencode('Lesson 4: Access Control Concepts'); ?>" 
       target="_blank" 
       class="download-btn" 
       style="display: inline-block; text-decoration: none;">
        Download PDF
    </a>
</form>

<div class="content">
    <div class="container">
        <h1>Lesson 4: Access Control Concepts</h1>
        <p>Understanding access control methods and principles.</p>

        <div class="lesson-content">
            <h2>Physical Access Controls</h2>
            <img src="assets/lesson4-image1.jpg" style="width: 300px; height: 200px; margin-top: 20px; margin-bottom: 20px;">


            <p>Physical access controls restrict access to physical locations, such as data centers and offices. This is achieved through security measures like:</p>
            <ul>
                <li>Locks and keys</li>
                <li>Security badges and access cards</li>
                <li>Biometric scanners</li>
                <li>Security personnel</li>
            </ul>
            
            <h2>Logical Access Controls</h2>
            <img src="assets/lesson4-image2.jpg" style="width: 600px; height: 400px; margin-top: 20px; margin-bottom: 20px;">

            <p>Logical access controls manage digital access to data and systems. These include:</p>
            <ul>
                <li>Username and password authentication</li>
                <li>Role-Based Access Control (RBAC)</li>
                <li>Multi-Factor Authentication (MFA)</li>
                <li>Encryption-based access restrictions</li>
            </ul>
            
            <h2>Principles of Access Control</h2>
            <p>Access control principles ensure that only authorized users have access to specific resources. The main principles include:</p>
            <ul>
                <li><strong>Least Privilege:</strong> Users should have only the necessary access required to perform their tasks.</li>
                <li><strong>Separation of Duties:</strong> Tasks are divided among multiple individuals to prevent fraud and errors.</li>
                <li><strong>Need-to-Know:</strong> Access is granted only when necessary for job functions.</li>
            </ul>
            
            <h2>Common Access Control Models</h2>
            <ul>
                <li><strong>Discretionary Access Control (DAC):</strong> The owner of the resource determines access permissions.</li>
                <li><strong>Mandatory Access Control (MAC):</strong> Access is regulated by a central authority based on classification levels.</li>
                <li><strong>Role-Based Access Control (RBAC):</strong> Access is assigned based on organizational roles.</li>
            </ul>
            
            <h2>Importance of Access Control</h2>
            <p>Implementing strong access control mechanisms helps in:</p>
            <ul>
                <li>Preventing unauthorized access</li>
                <li>Reducing security risks and insider threats</li>
                <li>Ensuring regulatory compliance</li>
            </ul>

            <h2>Security Controls</h2>
            <p>Security controls pertain to the physical, technical, and administrative mechanisms that act as safeguards or countermeasures prescribed for an information system.</p>
            <ul>
                <li><strong>Physical Controls:</strong> Using physical hardware devices, architectural features, and security actions to control, direct, or prevent the movement of people and equipment throughout a specific physical location.</li>
                <li><strong>Technical Controls:</strong> Also called logical controls, these are computer systems and networks directly implemented to provide automated protection from unauthorized access or misuse and facilitate the detection of security violations.</li>
                <li><strong>Administrative Controls:</strong> Also known as managerial controls, these are directives, guidelines, or advisories aimed at people within the organization to provide frameworks, constraints, and standards for human behavior.</li>
            </ul>

            <h2>Governance Elements and Processes</h2>
            <p>Governance elements include:</p>
            <ul>
                <li><strong>Procedures:</strong> Detailed steps to complete a task that supports departmental or organizational policies.</li>
                <li><strong>Policies:</strong> Guidance provided by organizational governance to ensure activities support industry standards and regulations.</li>
                <li><strong>Standards:</strong> Frameworks introduced by governance teams to support regulations.</li>
                <li><strong>Regulations:</strong> Laws issued by the government to carry financial penalties for noncompliance.</li>
            </ul>

            <h2>Regulations and Laws</h2>
            <p>Examples include:</p>
            <ul>
                <li><strong>Health Insurance Portability and Accountability Act (HIPAA):</strong> Governs the use of protected health information (PHI) in the United States.</li>
                <li><strong>General Data Protection Regulation (GDPR):</strong> Controls the use of Personally Identifiable Information (PII) of EU citizens and those in the EU.</li>
            </ul>

            <h2>Standards</h2>
            <p>Examples include:</p>
            <ul>
                <li><strong>International Organization for Standardization (ISO):</strong> Develops and publishes international standards.</li>
                <li><strong>National Institute of Standards and Technology (NIST):</strong> A US government agency that publishes a variety of technical standards.</li>
                <li><strong>Internet Engineering Task Force (IETF):</strong> Develops standards in communication protocols to ensure global connectivity.</li>
                <li><strong>Institute of Electrical and Electronics Engineers (IEEE):</strong> Sets standards for telecommunications, computer engineering, and similar disciplines.</li>
            </ul>

            <h2>Policies</h2>
            <p>Policy is broad but not detailed. Governance policies are used to moderate and control decision-making within an organization.</p>

            <h2>Procedures</h2>
            <p>Explicit, repeatable activities necessary to accomplish a specific task or set of tasks.</p>
        </div>

        <div class="button-container">
            <a href="lesson3.php" class="btn">Previous Lesson</a>
            <a href="quiz4.php" class="btn">Take Quiz</a>
            <a href="lesson5.php" class="btn">Next Lesson</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
