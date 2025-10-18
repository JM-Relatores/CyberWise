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
    <title>CyberWise - Quizzes</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', Arial, sans-serif;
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
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5));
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
            padding-top: 100px;
            padding-bottom: 50px;
        }

        .container {
            width: 85%;
            max-width: 1200px;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
            background: rgba(15, 15, 40, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .container h1 {
            margin-top: 0;
            color: #F5ECE4;
            font-size: 3rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .container h1::after {
            content: "";
            position: absolute;
            width: 60%;
            height: 4px;
            background: #FC6A0A;
            bottom: 0;
            left: 20%;
            border-radius: 2px;
        }

        .container p {
            color: #F5ECE4;
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .stats-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 15px;
            width: 150px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #FC6A0A;
        }

        .stat-label {
            color: #F5ECE4;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .quizzes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            width: 100%;
            padding: 0;
            list-style: none;
        }

        .quizzes li {
            margin: 0;
            transition: transform 0.3s;
        }

        .quizzes li:hover {
            transform: translateY(-5px);
        }

        .quiz-card {
            position: relative;
            display: flex;
            flex-direction: column;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .quiz-card:hover {
            box-shadow: 0 10px 20px rgba(252, 106, 10, 0.3);
            background: rgba(255, 255, 255, 0.15);
        }

        .difficulty {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .beginner {
            background: rgba(76, 175, 80, 0.3);
            color: #4CAF50;
            border: 1px solid rgba(76, 175, 80, 0.5);
        }

        .intermediate {
            background: rgba(255, 193, 7, 0.3);
            color: #FFC107;
            border: 1px solid rgba(255, 193, 7, 0.5);
        }

        .advanced {
            background: rgba(244, 67, 54, 0.3);
            color: #F44336;
            border: 1px solid rgba(244, 67, 54, 0.5);
        }

        .quiz-icon {
            padding: 30px 0 15px;
            font-size: 2.5rem;
            color: #FC6A0A;
        }

        .quiz-content {
            padding: 0 15px 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .quiz-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #F5ECE4;
            margin-bottom: 10px;
        }

        .quiz-info {
            display: flex;
            justify-content: center;
            margin: 15px 0;
            color: #ccc;
            gap: 20px;
        }

        .info-item {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
        }

        .info-item i {
            margin-right: 5px;
            color: #FC6A0A;
        }

        .quiz-btn {
            padding: 10px 20px;
            background: #FC6A0A;
            color: white;
            text-decoration: none;
            font-size: 1rem;
            border-radius: 30px;
            transition: all 0.3s;
            display: inline-block;
            font-weight: bold;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(252, 106, 10, 0.3);
            margin-top: auto;
        }

        .quiz-btn:hover {
            background: #ff8c42;
            transform: scale(1.05);
            color: rgb(10, 8, 49);
            box-shadow: 0 6px 12px rgba(252, 106, 10, 0.4);
        }

        @media (max-width: 768px) {
            .container {
                width: 90%;
                padding: 20px;
            }
            
            .container h1 {
                font-size: 2.2rem;
            }
            
            .quizzes {
                grid-template-columns: 1fr;
            }
            
            .stats-container {
                gap: 15px;
            }
            
            .stat-card {
                width: 120px;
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
            margin: 0 15px;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        .footer-container p {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 5px 0;
            padding: 0 50px;
            flex-wrap: wrap;
            gap: 30px;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="content">
    <div class="container">
        <h1>Cybersecurity Quizzes</h1>
        <p>Test your knowledge and track your progress with our interactive quizzes.</p>



        <ul class="quizzes">
            <li>
                <div class="quiz-card">
                    
                    <div class="quiz-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="quiz-content">
                        <div class="quiz-title">Security Principles</div>
                        <div class="quiz-info">
                            <div class="info-item"><i class="fas fa-question-circle"></i> 10 Questions</div>
                            <div class="info-item"><i class="fas fa-clock"></i> 2 min 30 sec</div>
                        </div>
                        <a href="quiz1.php" class="quiz-btn">Start Quiz</a>
                    </div>
                </div>
            </li>
            <li>
                <div class="quiz-card">
                    
                    <div class="quiz-icon">
                        <i class="fas fa-bug"></i>
                    </div>
                    <div class="quiz-content">
                        <div class="quiz-title">Cybersecurity Threats</div>
                        <div class="quiz-info">
                            <div class="info-item"><i class="fas fa-question-circle"></i> 10 Questions</div>
                            <div class="info-item"><i class="fas fa-clock"></i> 2 min 30 sec</div>
                        </div>
                        <a href="quiz2.php" class="quiz-btn">Start Quiz</a>
                    </div>
                </div>
            </li>
            <li>
                <div class="quiz-card">
                    
                    <div class="quiz-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="quiz-content">
                        <div class="quiz-title">Cryptographic Solutions</div>
                        <div class="quiz-info">
                            <div class="info-item"><i class="fas fa-question-circle"></i> 10 Questions</div>
                            <div class="info-item"><i class="fas fa-clock"></i> 2 min 30 sec</div>
                        </div>
                        <a href="quiz3.php" class="quiz-btn">Start Quiz</a>
                    </div>
                </div>
            </li>
            <li>
                <div class="quiz-card">
                    
                    <div class="quiz-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="quiz-content">
                        <div class="quiz-title">Access Control Concepts</div>
                        <div class="quiz-info">
                            <div class="info-item"><i class="fas fa-question-circle"></i> 10 Questions</div>
                            <div class="info-item"><i class="fas fa-clock"></i> 2 min 30 sec</div>
                        </div>
                        <a href="quiz4.php" class="quiz-btn">Start Quiz</a>
                    </div>
                </div>
            </li>
            <li>
                <div class="quiz-card">
                    
                    <div class="quiz-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <div class="quiz-content">
                        <div class="quiz-title">Network Security</div>
                        <div class="quiz-info">
                            <div class="info-item"><i class="fas fa-question-circle"></i> 10 Questions</div>
                            <div class="info-item"><i class="fas fa-clock"></i> 2 min 30 sec</div>
                        </div>
                        <a href="quiz5.php" class="quiz-btn">Start Quiz</a>
                    </div>
                </div>
            </li>
            <li>
                <div class="quiz-card">
                    
                    <div class="quiz-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div class="quiz-content">
                        <div class="quiz-title">Security Operations</div>
                        <div class="quiz-info">
                            <div class="info-item"><i class="fas fa-question-circle"></i> 10 Questions</div>
                            <div class="info-item"><i class="fas fa-clock"></i> 2 min 30 sec</div>
                        </div>
                        <a href="quiz6.php" class="quiz-btn">Start Quiz</a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    // You can implement dynamic stats tracking here
    // For example, retrieving the user's quiz performance from a database
</script>

</body>
</html>