<?php
// Include database connection
require_once 'db.php';

// Set content type to JSON
header('Content-Type: application/json');

// Default response
$response = [
    'valid' => false,
    'message' => 'Invalid request'
];

// Check if email was submitted
if (isset($_POST['email']) && !empty($_POST['email'])) {
    $email = trim($_POST['email']);
    
    // Validate email format first
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response = [
            'valid' => false,
            'message' => 'Invalid email format'
        ];
    } else {
        try {
            // Prepare SQL statement to check if email exists
            $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            
            if ($row['count'] > 0) {
                // Email already exists
                $response = [
                    'valid' => false,
                    'message' => 'Email is already registered'
                ];
            } else {
                // Email is available
                $response = [
                    'valid' => true,
                    'message' => 'Email is available'
                ];
            }
            
            $stmt->close();
        } catch (Exception $e) {
            // Handle database errors
            $response = [
                'valid' => false,
                'message' => 'Server error, please try again later'
            ];
            
            // Log the error (not visible to users)
            error_log('Database error in check_email_exist.php: ' . $e->getMessage());
        }
    }
}

// Return JSON response
echo json_encode($response);
exit;
?>