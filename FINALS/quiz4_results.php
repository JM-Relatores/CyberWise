<?php
require_once 'session_manager.php';

// Check if user is not logged in
if(!isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to login page
    header("Location: login.php");
    exit(); // Stop further execution
}
session_regenerate_id(true);
// Get the shuffled questions from session
$quiz_questions = isset($_SESSION['quiz4_questions']) ? $_SESSION['quiz4_questions'] : [];

// If questions aren't in session (unlikely but possible), use the default order
if (empty($quiz_questions)) {
    // Define default quiz answers
    $answers = [
        "q1" => "a",
        "q2" => "d",
        "q3" => "a",
        "q4" => "c",
        "q5" => "a",
        "q6" => "a",
        "q7" => "b",
        "q8" => "b",
        "q9" => "c",
        "q10" => "a",
    ];
} else {
    // Build answers array from session data
    $answers = [];
    foreach ($quiz_questions as $question) {
        $answers[$question['id']] = $question['correct'];
    }
}

$score = 0;
$results = [];

// Process the answers
foreach ($answers as $question => $correct_answer) {
    $user_answer = isset($_POST[$question]) ? $_POST[$question] : "Not answered";
    $is_correct = $user_answer === $correct_answer;
    if ($is_correct) {
        $score++;
    }
    
    // Find the question text for display
    $question_text = "";
    $options = [];
    foreach ($quiz_questions as $q) {
        if ($q['id'] === $question) {
            $question_text = $q['question'];
            $options = $q['options'];
            break;
        }
    }
    
    $results[$question] = [
        "user_answer" => $user_answer,
        "correct_answer" => $correct_answer,
        "is_correct" => $is_correct,
        "question_text" => $question_text,
        "options" => $options
    ];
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

        .container h3 {
            color: #FC6A0A;
            text-align: center;
            margin-top: 20px;
        }

        .result-card {
            margin: 15px auto;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            width: 80%;
            text-align: left;
            color: #F5ECE4;
        }

        .question-text {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .result-options {
            margin-bottom: 10px;
        }

        .result-answer {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .correct {
            color: #4caf50;
            font-weight: bold;
        }

        .incorrect {
            color: #f44336;
            font-weight: bold;
        }

        .btn-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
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
            margin: 5px;
        }

        .btn:hover {
            background: rgb(211, 37, 6);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 95%;
                padding: 20px;
            }
            .result-card {
                width: 95%;
            }
            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="content">
        <div class="container">
            <h1>Quiz 4 Results</h1>
            <p>Your Score: <strong><?php echo $score; ?>/<?php echo count($answers); ?></strong></p>
            <h3>Review Your Answers:</h3>
            
            <?php 
            $qNum = 1;
            foreach ($results as $q_id => $data) { 
                if (empty($data['question_text']) && empty($quiz_questions)) {
                    // If we don't have question data and are using default answers, display simplified view
                    ?>
                    <div class="result-card">
                        <div class="question-text">Question <?php echo substr($q_id, 1); ?></div>
                        <div class="result-answer">
                            Your Answer: 
                            <strong class="<?php echo $data['is_correct'] ? 'correct' : 'incorrect'; ?>">
                                <?php echo $data['user_answer']; ?>
                            </strong>
                            - Correct Answer: <strong><?php echo $data['correct_answer']; ?></strong>
                            <?php echo $data['is_correct'] ? "✅" : "❌"; ?>
                        </div>
                    </div>
                    <?php
                } else if (!empty($data['question_text'])) {
                    // Display detailed view with question text and options
                    ?>
                    <div class="result-card">
                        <div class="question-text">
                            Question <?php echo $qNum; ?>: <?php echo $data['question_text']; ?>
                        </div>
                        
                        <div class="result-options">
                            <?php foreach($data['options'] as $key => $text) { ?>
                                <div>
                                    <?php echo $key; ?>) <?php echo $text; ?>
                                    <?php 
                                        if ($key === $data['correct_answer']) echo ' <span class="correct">✓</span>';
                                        else if ($key === $data['user_answer'] && !$data['is_correct']) echo ' <span class="incorrect">✗</span>';
                                    ?>
                                </div>
                            <?php } ?>
                        </div>
                        
                        <div class="result-answer">
                            Your answer: 
                            <strong class="<?php echo $data['is_correct'] ? 'correct' : 'incorrect'; ?>">
                                <?php 
                                if ($data['user_answer'] === "Not answered") {
                                    echo "Not answered";
                                } else {
                                    echo $data['user_answer'] . ") " . $data['options'][$data['user_answer']]; 
                                }
                                ?>
                            </strong>
                            <?php echo $data['is_correct'] ? "✅" : "❌"; ?>
                        </div>
                    </div>
                <?php
                }
                $qNum++;
            } 
            ?>
            
            <div class="btn-container">
                <a href="quiz4.php" class="btn">Try Again</a>
                <a href="quizzes.php" class="btn">Back to Quizzes</a>
                <a href="lesson5.php" class="btn">Next Lesson</a>
                <?php if ($score === count($answers)) { ?>
                    <a href="generate_certificate_tcpdf.php?username=<?php echo urlencode($_SESSION['username']); ?>&lesson=<?php echo urlencode('Lesson 4: Access Control Concepts'); ?>" class="btn" target="_blank">Download Certificate</a>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>