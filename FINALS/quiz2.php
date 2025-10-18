<?php
require_once 'session_manager.php';

// Check if user is not logged in
if(!isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to login page
    header("Location: login.php");
    exit(); // Stop further execution
}

// Define all quiz questions with their answers
$quiz_questions = [
    [
        //1
        'question' => 'This is a type of Cybersecurity Threats that is a Malicious software designed to disrupt, damage, or gain unauthorized access to
 computer systems.',
        'options' => [
            'a' => 'Malware',
            'b' => 'Phishing',
            'c' => 'Denial-of-Service (DoS) Attacks',
            'd' => 'Ransomware'
        ],
        'correct' => 'a',
        'id' => 'q1'
    ],
    [
        //2
        'question' => 'This is a type of Cybersecurity Threats that is a Attacks aimed at disrupting the availability of a system or
 network by overwhelming it with traffic.',
         'options' => [
           'a' => 'Malware',
            'b' => 'Phishing',
            'c' => 'Denial-of-Service (DoS) Attacks',
            'd' => 'Ransomware'
        ],
        'correct' => 'c',
        'id' => 'q2'
    ],
    [   //3
        'question' => 'This ia a Risk Management process that a Potential adverse impacts that result from the possibility of
 unauthorized access, use, disclosure, disruption, modification, or destruction of information and/or
 information systems.',
         'options' => [
           'a' => 'Malware',
            'b' => 'Phishing',
            'c' => 'Denial-of-Service (DoS) Attacks',
            'd' => 'Ransomware'
        ],
        'correct' => 'b',
        'id' => 'q3'
    ],
    [   //4
        'question' => 'This is a type of Cybersecurity Threats that is A type of malware that encrypts a victims data and demands payment for the
 decryption key.',
         'options' => [
           'a' => 'Malware',
            'b' => 'Phishing',
            'c' => 'Denial-of-Service (DoS) Attacks',
            'd' => 'Ransomware'
        ],
        'correct' => 'd',
        'id' => 'q4'
    ],
    [   //5
        'question' => 'It is Employees or individuals with access to systems who may cause harm intentionally or
 unintentionally. What threat Actor is that?  ',
        'options' => [
            'a' => 'Insider',
            'b' => 'Outside',
            'c' => 'Formal Entities',
            'd' => 'Intelligence Gatherers'
        ],
        'correct' => 'a',
        'id' => 'q5'
    ],
    [   //6
        'question' => 'It is a Competitors, nation-states, or hacktivist groups conducting cyber operations.
What threat Actor is that?  ',
        'options' => [
            'a' => 'Insider',
            'b' => 'Outside',
            'c' => 'Formal Entities',
            'd' => 'Intelligence Gatherers'
        ],
        'correct' => 'c',
        'id' => 'q6'
    ],
    [   //7
        'question' => ' Entities engaged in cyber espionage to gather sensitive data. What threat Actor is that?',
        'options' => [
            'a' => 'Insider',
            'b' => 'Outside',
            'c' => 'Formal Entities',
            'd' => 'Intelligence Gatherers'
        ],
        'correct' => 'd',
        'id' => 'q7'
    ],
    [ //8
        'question' => 'What is the Potential adverse impacts that result from the possibility of
 unauthorized access, use, disclosure, disruption, modification, or destruction of information and/or
 information systems.',
        'options' => [
            'a' => 'Risk Assessment',
            'b' => 'Risk threatment.',
            'c' => 'Vulnerability',
            'd' => 'Information Security Risk'
        ],
        'correct' => 'd',
        'id' => 'q8'
    ],
    [   //9
        'question' => 'It is a Risk Management Terminology that is something in need of protection.',
        'options' => [
            'a' => 'Asset',
            'b' => 'Vulnerability.',
            'c' => 'Threat',
             'd' => 'Information Security Risk'
        ],
        'correct' => 'a',
        'id' => 'q9'
    ],
      [
        //10
        'question' => 'It is a Risk Management Terminology that is Something or someone that aims to exploit a vulnerability',
        'options' => [
            'a' => 'Asset',
            'b' => 'Vulnerability.',
            'c' => 'Threat',
             'd' => 'Information Security Risk'
        ],
        'correct' => 'c',
        'id' => 'q10'
    ]
];

// Shuffle questions
shuffle($quiz_questions);

// Shuffle options for each question without using references
foreach ($quiz_questions as $i => $question) {
    $options = $question['options'];
    $correct_key = $question['correct'];
    $correct_value = $options[$correct_key];
    
    // Get option keys and values separately
    $keys = array_keys($options);
    $values = array_values($options);
    
    // Shuffle the values while keeping keys in original order
    shuffle($values);
    
    // Rebuild options array with original keys and shuffled values
    $shuffled_options = array_combine($keys, $values);
    
    // Find the new key for the correct answer
    foreach ($shuffled_options as $key => $value) {
        if ($value === $correct_value) {
            $new_correct_key = $key;
            break;
        }
    }
    
    // Update the question in the array
    $quiz_questions[$i]['options'] = $shuffled_options;
    $quiz_questions[$i]['correct'] = $new_correct_key;
}

// Store the shuffled questions in session
$_SESSION['quiz2_questions'] = $quiz_questions;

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

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #F5ECE4;
        }

        .question-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            width: 100%;
            max-width: 600px;
            text-align: left;
        }

        input[type="radio"]:checked {
            accent-color: darkblue;
        }

        input[type="radio"] {
            cursor: pointer; /* Changes cursor to pointer on hover */
        }

        label {
            margin: 10px 0 5px;
            font-weight: bold;
        }

        input[type="radio"] {
            margin-right: 10px;
        }

        .submit-btn {
            background: #FC6A0A;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: 0.3s;
            margin-top: 15px;
        }

        .submit-btn:hover {
            background: rgb(211, 37, 6);
        }

        /* Updated progress bar container */
        .progress-container {
            position: sticky;
            top: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 0;
            z-index: 1000;
            margin-bottom: 20px;
        }

        /* Progress bar stays centered */
        .progress-wrapper {
            position: relative;
            width: 50%; /* Width of progress bar */
        }

        .progress-bar {
            background-color: #f3f3f3;
            border-radius: 13px;
            padding: 3px;
            width: 100%;
            overflow: hidden;
        }

        .progress {
            background-color: #4caf50;
            width: 0%;
            height: 20px;
            border-radius: 10px;
            transition: width 0.5s ease-in-out;
        }

        /* Timer positioned to the right of the progress bar */
        #timer {
            position: absolute;
            right: -180px; /* Adjust as needed */
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            font-weight: bold;
            color: red;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .container {
                width: 90%;
            }
            .progress-wrapper {
                width: 70%;
            }
            #timer {
                right: -100px;
                font-size: 16px;
            }
        }

        @media (max-width: 576px) {
            .progress-wrapper {
                width: 60%;
            }
            #timer {
                right: -90px;
                font-size: 14px;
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
    <div class="content">
        <div class="container">
            <h1>Quiz 2: Cybersecurity Threats</h1>
            <p>Test your knowledge on cybersecurity threats.</p>
            
            <!-- Updated progress container with centered progress bar and right-aligned timer -->
            <div class="progress-container">
                <div class="progress-wrapper">
                    <div class="progress-bar">
                        <div class="progress" id="progress"></div>
                    </div>
                    <div id="timer">Time Left: 2:30</div>
                </div>
            </div>
            
            <form id="quizForm" action="quiz2_results.php" method="POST">
                <?php 
                // Display each question in its shuffled order
                foreach($quiz_questions as $index => $q) {
                    $questionNum = $index + 1; // For display purposes
                ?>
                <div class="question-card">
                    <label><?php echo $questionNum; ?>. <?php echo $q['question']; ?></label><br>
                    <?php foreach($q['options'] as $option_key => $option_text) { ?>
                        <input type="radio" name="<?php echo $q['id']; ?>" value="<?php echo $option_key; ?>"> 
                        <?php echo $option_key; ?>) <?php echo $option_text; ?><br>
                    <?php } ?>
                    <!-- Hidden field to track the original question ID -->
                    <input type="hidden" name="question_order[]" value="<?php echo $q['id']; ?>">
                </div>
                <?php } ?>

                <input type="submit" value="Submit Quiz" class="submit-btn">
            </form>

        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        // Function to update the progress bar
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form');
            const progress = document.getElementById('progress');
            const totalQuestions = form.querySelectorAll('.question-card').length;
            
            form.addEventListener('change', function () {
                let answeredQuestions = form.querySelectorAll('input[type="radio"]:checked').length;
                let progressPercentage = (answeredQuestions / totalQuestions) * 100;
                progress.style.width = progressPercentage + '%';
            });
        });

        let timeLeft = 150; // 2 minutes in seconds

        function startTimer() {
            const timerDisplay = document.getElementById("timer");
            const form = document.getElementById("quizForm");

            function updateTimer() {
                let minutes = Math.floor(timeLeft / 60);
                let seconds = timeLeft % 60;
                timerDisplay.innerText = `Time Left: ${minutes}:${seconds < 10 ? "0" : ""}${seconds}`;
                timeLeft--;

                if (timeLeft < 0) {
                    clearInterval(timer);
                    form.submit(); // Auto-submit when time runs out
                }
            }

            updateTimer(); // Initialize display
            let timer = setInterval(updateTimer, 1000); // Update every second
        }

        window.onload = startTimer;
    </script>
</body>
</html>