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
        'question' => 'What is the Security Principles of Information assurance that Ensures the information is accessible only to those authorized to have access.',
        'options' => [
            'a' => 'Integrity',
            'b' => 'Confidentiality',
            'c' => 'System Integrity',
            'd' => 'Availability'
        ],
        'correct' => 'b',
        'id' => 'q1'
    ],
    [
        //2
        'question' => 'Which of the following is NOT a key security principle?',
        'options' => [
            'a' => 'Confidentiality',
            'b' => 'Availability',
            'c' => 'Non-repudiation',
            'd' => 'System Integrity'
        ],
        'correct' => 'd',
        'id' => 'q2'
    ],
    [   //3
        'question' => 'Which concept is Safeguarding the accuracy and completeness of information and processing methods?',
        'options' => [
            'a' => 'Confidentiality',
            'b' => 'Integrity',
            'c' => 'System Integrity',
            'd' => 'Availability'
        ],
        'correct' => 'b',
        'id' => 'q3'
    ],
    [   //4
        'question' => 'What does availability in cybersecurity ensure?',
        'options' => [
            'a' => 'Ensuring data is accurate and consistent',
            'b' => 'Ensuring data is accessible to authorized users when needed',
            'c' => 'Protecting data from unauthorized access',
            'd' => 'Ensuring data is encrypted'
        ],
        'correct' => 'b',
        'id' => 'q4'
    ],
    [   //5
        'question' => 'Which principle ensures that actions or transactions cannot be denied after they have
 occurred?',
        'options' => [
            'a' => 'Authentication',
            'b' => 'Authorization',
            'c' => 'Non-repudiation',
            'd' => 'Integrity'
        ],
        'correct' => 'c',
        'id' => 'q5'
    ],
    [   //6
        'question' => 'What is the purpose of non-repudiation in cybersecurity?',
        'options' => [
            'a' => 'To ensure data is accurate',
            'b' => 'To protect data from unauthorized access',
            'c' => 'To ensure actions or transactions cannot be denied',
            'd' => 'To ensure data is encrypted'
        ],
        'correct' => 'c',
        'id' => 'q6'
    ],
    [
        'question' => 'Which of the following is an example of protecting sensitive information using access controls?',
        'options' => [
            'a' => 'Confidentiality',
            'b' => 'Integrity',
            'c' => 'Availability',
            'd' => 'Authentication'
        ],
        'correct' => 'a',
        'id' => 'q7'
    ],
    [
        'question' => 'Which of the following is an example of Something You Have?',
        'options' => [
            'a' => 'Tokens, memory cards, smart cards.',
            'b' => 'Passwords or passphrases.',
            'c' => 'Biometrics, measurable characteristics.',
        ],
        'correct' => 'a',
        'id' => 'q8'
    ],
    [
        'question' => 'Which of the following is an example of Something You Know?',
        'options' => [
            'a' => 'Tokens, memory cards, smart cards.',
            'b' => 'Passwords or passphrases.',
            'c' => 'Biometrics, measurable characteristics.',
        ],
        'correct' => 'b',
        'id' => 'q9'
    ],
      [
        'question' => 'Which of the following is an example of Something You Are?',
        'options' => [
            'a' => 'Tokens, memory cards, smart cards.',
            'b' => 'Passwords or passphrases.',
            'c' => 'Biometrics, measurable characteristics.',
        ],
        'correct' => 'c',
        'id' => 'q10'
    ]
];

// Shuffle questions
shuffle($quiz_questions);

// Create a new array to hold unique questions based on their 'id'
$unique_questions = [];
$used_ids = [];

foreach ($quiz_questions as $question) {
    // Only add the question if we haven't seen this ID before
    if (!in_array($question['id'], $used_ids)) {
        $used_ids[] = $question['id'];
        $unique_questions[] = $question;
    }
}

// Replace the original quiz_questions with our unique set
$quiz_questions = $unique_questions;

// Limit to only 5 questions (or however many you want to display)
$quiz_questions = array_slice($quiz_questions, 0, 10);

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
$_SESSION['quiz1_questions'] = $quiz_questions;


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
            <h1>Quiz 1: Security Principles</h1>
            <p>Test your knowledge on security principles.</p>
            
            <!-- Updated progress container with centered progress bar and right-aligned timer -->
            <div class="progress-container">
                <div class="progress-wrapper">
                    <div class="progress-bar">
                        <div class="progress" id="progress"></div>
                    </div>
                    <div id="timer">Time Left: 2:30</div>
                </div>
            </div>
            
            <form id="quizForm" action="quiz1_results.php" method="POST">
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