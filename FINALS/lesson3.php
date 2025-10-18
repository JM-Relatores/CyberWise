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
    <input type="hidden" name="lesson" value="lesson3.php">
    <input type="hidden" name="title" value="Lesson 3: Cryptographic Solutions">
    <a href="download_pdf.php?lesson=lesson3.php&title=<?php echo urlencode('Lesson 3: Cryptographic Solutions'); ?>" 
       target="_blank" 
       class="download-btn" 
       style="display: inline-block; text-decoration: none;">
        Download PDF
    </a>
</form>

<div class="content">
    <div class="container">
        <h1>Lesson 3: Cryptographic Solutions</h1>
        <p>Exploring various cryptographic methods and their applications.</p>

        <div class="lesson-content">
            <h2>Cryptographic Algorithms</h2>
            <p>Cryptographic algorithms are mathematical formulas used to encrypt and decrypt data. Some widely used algorithms include:</p>
            <ul>
                <li><strong>AES (Advanced Encryption Standard)</strong>: A symmetric encryption algorithm widely used for securing sensitive data.</li>
                <li><strong>RSA (Rivest-Shamir-Adleman)</strong>: An asymmetric encryption algorithm used for secure data transmission.</li>
                <li><strong>SHA (Secure Hash Algorithm)</strong>: A cryptographic hash function used for integrity verification.</li>
                <li><strong>MD5 (Message Digest Algorithm #5)</strong>: Produces a 128-bit digest.</li>
                <li>Example: <a href="https://emn178.github.io/online-tools/sha256.html" target="_blank">SHA256 Online Tool</a></li>
            </ul>
            
            <h2>Cryptographic Concepts</h2>
            <p>Cryptography is the art of making information secure by encoding it. Here are some key concepts:</p>
            <ul>
                <li><strong>Plaintext (or cleartext):</strong> Unencrypted message.</li>
                <li><strong>Ciphertext:</strong> Encrypted message.</li>
                <li><strong>Algorithm:</strong> Process used to encrypt and decrypt a message.</li>
                <li><strong>Cryptanalysis:</strong> Art of cracking cryptographic systems.</li>
            </ul>
            <img src="assets/lesson3.jpg" style="width: 400px; height: 300px; margin-top: 20px; margin-bottom: 20px;">

            <h2>Symmetric Encryption</h2>
            <p>A symmetric algorithm is one in which encryption and decryption are both performed by the same secret key.</p>
            <ul>
                <li><strong>Key Length:</strong> Modern symmetric ciphers use a pseudorandomly generated number of bits.</li>
            </ul>

            <h2>Asymmetric Encryption</h2>
            <p>Encryption and decryption are performed by two different but related public and private keys in a key pair.</p>

            <h2>Hashing</h2>
            <p>Hashing produces a fixed-length string of bits from an input plaintext. Popular implementations include:</p>
            <ul>
                <li><strong>Secure Hash Algorithm (SHA):</strong> Considered the strongest algorithm.</li>
                <li><strong>Message Digest Algorithm #5 (MD5):</strong> Produces a 128-bit digest.</li>
            </ul>

            <h2>Digital Signatures</h2>
            <p>Public key cryptography and hashing can be combined to make a digital signature, ensuring message authenticity and integrity.</p>

            <h2>Public Key Infrastructure (PKI)</h2>
            <p>PKI is a framework that manages digital keys and certificates. It ensures secure communication and authentication by providing:</p>
            <ul>
                <li>Digital certificates issued by a trusted Certificate Authority (CA).</li>
                <li>Public and private key pairs for secure encryption and decryption.</li>
                <li>Authentication mechanisms to verify the legitimacy of communication parties.</li>
            </ul>
            <p>PKI can use private or third-party CAs. Digital certificates are essentially a wrapper for a subject's public key containing information about the subject and issuer.</p>
            
            <h2>Cryptographic Solutions</h2>
            <p>To enhance security, various cryptographic techniques are used:</p>
            <ul>
                <li><strong>Encryption</strong>: Converts plaintext into ciphertext to protect data confidentiality.</li>
                <li><strong>Hashing</strong>: Generates a fixed-length hash value from input data, ensuring integrity.</li>
                <li><strong>Digital Signatures</strong>: Uses cryptographic methods to verify message authenticity.</li>
                <li><strong>SSL/TLS</strong>: Secures internet communication by encrypting data in transit.</li>
            </ul>
            
            <h2>Encryption Supporting Confidentiality</h2>
            <p>If data is encrypted, it remains safe even if someone steals the storage device or intercepts it during transfer. The attacker won’t be able to read or modify the stolen data.</p>
            <ul>
                <li><strong>Data States:</strong>
                    <ul>
                        <li><strong>Data at rest:</strong> Data in persistent storage.</li>
                        <li><strong>Data in transit:</strong> Data transmitted over a network.</li>
                        <li><strong>Data in use:</strong> Data present in volatile memory.</li>
                    </ul>
                </li>
                <li><strong>Disk and File Encryption:</strong>
                    <ul>
                        <li><strong>Full Disk and Partition Encryption:</strong> Encrypts the entire disk.</li>
                        <li><strong>Volume and File Encryption:</strong> Encrypts entire storage volumes or individual files.</li>
                    </ul>
                </li>
                <li><strong>Transport Encryption and Key Exchange:</strong>
                    <ul>
                        <li><strong>Wi-Fi Protected Access (WPA):</strong> Secures traffic over a wireless network.</li>
                        <li><strong>Internet Protocol Security (IPsec):</strong> Secures traffic between endpoints over a public network.</li>
                        <li><strong>Transport Layer Security (TLS):</strong> Secures application data sent over a network.</li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="button-container">
            <a href="lesson2.php" class="btn">Previous Lesson</a>
            <a href="quiz3.php" class="btn">Take Quiz</a>
            <a href="lesson4.php" class="btn">Next Lesson</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
