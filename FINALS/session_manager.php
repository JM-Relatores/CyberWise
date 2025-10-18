
<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set session timeout (in seconds) - 30 minutes by default
$session_timeout = 1800; 

// List of public pages that don't require login
$public_pages = [
    'contact.php',
    'about.php',
    'index.php',
    'login.php',
    'register.php',
    'logout.php',
    'forgot_password.php', // Added to public pages
    'reset_password.php',  // Added to public pages
    'verify_reset.php',
    'test_password_reset.php',
    // Add other public pages here
];

// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);

// Check if current page is public
$is_public_page = in_array($current_page, $public_pages);

// Add browser fingerprint validation
function validateSessionBrowser() {
    $current_browser = $_SERVER['HTTP_USER_AGENT'];
    
    if (!isset($_SESSION['browser_fingerprint'])) {
        $_SESSION['browser_fingerprint'] = $current_browser;
        return true;
    }
    
    return $_SESSION['browser_fingerprint'] === $current_browser;
}

// Force session validation on each page load
function validateSession() {
    global $session_timeout;
    
    if (!isset($_SESSION['user_id'])) {
        return false;
    }
    
    // Validate browser fingerprint
    if (!validateSessionBrowser()) {
        $_SESSION['timeout_message'] = "Session invalid: Browser mismatch detected.";
        return false;
    }
    
    // Check session timeout
    if (!isset($_SESSION['last_activity']) || 
        (time() - $_SESSION['last_activity']) > $session_timeout) {
        $_SESSION['timeout_message'] = "Your session has expired due to inactivity. Please login again.";
        return false;
    }
    
    // Check if login timestamp exists
    if (!isset($_SESSION['login_timestamp'])) {
        $_SESSION['timeout_message'] = "Session invalid: Missing login timestamp.";
        return false;
    }
    
    // All validations passed
    return true;
}

// Handle logout function
function performLogout() {
    // Store the message before destroying session
    $wasTimedOut = isset($_SESSION['timeout_message']);
    $timeoutMessage = $wasTimedOut ? $_SESSION['timeout_message'] : "You have been logged out successfully.";
    
    // Clear all session variables
    session_unset();
    
    // Destroy the session
    session_destroy();
    
    // Start a fresh session for messages
    session_start();
    
    // Set appropriate message based on whether it was a timeout or manual logout
    if ($wasTimedOut) {
        $_SESSION['timeout_message'] = $timeoutMessage;
    } else {
        $_SESSION['logout_message'] = "You have been logged out successfully.";
    }
    
    // Redirect to login page
    header("Location: login.php");
    exit();
}

// Special case for login page processing - don't validate session
if ($current_page === 'login.php' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Skip validation for login form submission
    // Just ensure we have a session started
    $_SESSION['last_activity'] = time();
} else if ($is_public_page) {
    // This is a public page, mark it in session
    $_SESSION['on_public_page'] = true;
    
    // If user is logged in, update their last activity time
    if (isset($_SESSION['user_id'])) {
        $_SESSION['last_activity'] = time();
    }
    
    // Handle logout page separately
    if ($current_page === 'logout.php') {
        performLogout();
    }
    
    // Don't do anything special for forgot_password.php and reset_password.php
    // They should work normally as public pages
    
} else {
    // This is a protected page, verify the session is valid
    if (!validateSession()) {
        // Session is invalid, perform logout and redirect
        performLogout();
    }
    
    // Update last activity time
    $_SESSION['last_activity'] = time();
    
    // Clear the public page flag
    unset($_SESSION['on_public_page']);
}
?>