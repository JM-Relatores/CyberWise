<?php
/**
 * Password Policy Implementation
 * 
 * This file handles password policy validation for the CyberWise application
 */

class PasswordPolicy {
    // Minimum password requirements
    const MIN_LENGTH = 8;
    const REQUIRE_UPPERCASE = true;
    const REQUIRE_LOWERCASE = true;
    const REQUIRE_NUMBER = true;
    const REQUIRE_SPECIAL = true;
    const MIN_SPECIAL_CHARS = 1;
    const DISALLOW_USERNAME_IN_PASSWORD = true;
    const DISALLOW_COMMON_PASSWORDS = true;
    
    // List of most common passwords to disallow
    private static $commonPasswords = [
        'password', '123456', '12345678', 'qwerty', 'admin',
        'welcome', 'password123', 'abc123', 'letmein', '123456789',
        'monkey', '1234567', 'sunshine', 'iloveyou', 'trustno1',
        'princess', 'admin123', 'welcome123', 'login', 'qwerty123'
    ];

    /**
     * Validates a password against all policy requirements
     * 
     * @param string $password The password to validate
     * @param string $username The username to check against (optional)
     * @return array ['valid' => bool, 'errors' => array]
     */
    public static function validatePassword($password, $username = '') {
        $result = [
            'valid' => true,
            'errors' => []
        ];

        // Check password length
        if (strlen($password) < self::MIN_LENGTH) {
            $result['valid'] = false;
            $result['errors'][] = "Password must be at least " . self::MIN_LENGTH . " characters long";
        }

        // Check for uppercase letters
        if (self::REQUIRE_UPPERCASE && !preg_match('/[A-Z]/', $password)) {
            $result['valid'] = false;
            $result['errors'][] = "Password must contain at least one uppercase letter";
        }

        // Check for lowercase letters
        if (self::REQUIRE_LOWERCASE && !preg_match('/[a-z]/', $password)) {
            $result['valid'] = false;
            $result['errors'][] = "Password must contain at least one lowercase letter";
        }

        // Check for numbers
        if (self::REQUIRE_NUMBER && !preg_match('/[0-9]/', $password)) {
            $result['valid'] = false;
            $result['errors'][] = "Password must contain at least one number";
        }

        // Check for special characters
        if (self::REQUIRE_SPECIAL) {
            $specialChars = preg_match_all('/[^A-Za-z0-9]/', $password);
            if ($specialChars < self::MIN_SPECIAL_CHARS) {
                $result['valid'] = false;
                $result['errors'][] = "Password must contain at least " . self::MIN_SPECIAL_CHARS . " special character";
            }
        }

        // Check if password contains username
        if (self::DISALLOW_USERNAME_IN_PASSWORD && !empty($username) && stripos($password, $username) !== false) {
            $result['valid'] = false;
            $result['errors'][] = "Password cannot contain your username";
        }

        // Check against common passwords
        if (self::DISALLOW_COMMON_PASSWORDS && in_array(strtolower($password), self::$commonPasswords)) {
            $result['valid'] = false;
            $result['errors'][] = "Password is too common and easily guessed";
        }

        return $result;
    }

    /**
     * Returns password requirements as a formatted string
     * 
     * @return string Password requirements
     */
    public static function getPasswordRequirements() {
        $requirements = "Password must:";
        $requirements .= "<ul>";
        $requirements .= "<li>Be at least " . self::MIN_LENGTH . " characters long</li>";
        
        if (self::REQUIRE_UPPERCASE) {
            $requirements .= "<li>Contain at least one uppercase letter</li>";
        }
        
        if (self::REQUIRE_LOWERCASE) {
            $requirements .= "<li>Contain at least one lowercase letter</li>";
        }
        
        if (self::REQUIRE_NUMBER) {
            $requirements .= "<li>Contain at least one number</li>";
        }
        
        if (self::REQUIRE_SPECIAL) {
            $requirements .= "<li>Contain at least " . self::MIN_SPECIAL_CHARS . " special character</li>";
        }
        
        $requirements .= "</ul>";
        
        return $requirements;
    }
}
?>