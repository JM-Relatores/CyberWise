<?php

// Define all quiz questions with their answers
$quiz_questions = [
    [
        'question' => 'What is the primary goal of confidentiality in cybersecurity?',
        'options' => [
            'a' => 'To ensure information is accurate and trustworthy',
            'b' => 'To ensure information is accessible only to authorized users',
            'c' => 'To maintain hardware and software',
            'd' => 'To provide backup solutions'
        ],
        'correct' => 'b',
        'id' => 'q1'
    ],
    [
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
    [
        'question' => 'Which concept ensures data has not been altered in an unauthorized manner?',
        'options' => [
            'a' => 'Confidentiality',
            'b' => 'Non-repudiation',
            'c' => 'System Integrity',
            'd' => 'Availability'
        ],
        'correct' => 'c',
        'id' => 'q3'
    ],
    [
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
    [
        'question' => 'Which principle is concerned with verifying the identity of users, devices, or other entities in a system?',
        'options' => [
            'a' => 'Authentication',
            'b' => 'Authorization',
            'c' => 'Non-repudiation',
            'd' => 'Integrity'
        ],
        'correct' => 'a',
        'id' => 'q5'
    ],
    [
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
    ]
];







// If questions aren't in session (unlikely but possible), use the default order
if (empty($quiz_questions)) {
    // Define default quiz answers
    $answers = [
        "q1" => "b",
        "q2" => "d",
        "q3" => "c",
        "q4" => "b",
        "q5" => "a",
        "q6" => "c",
        "q7" => "a"
    ];
}


?>