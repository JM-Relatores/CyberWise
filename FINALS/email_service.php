<?php
/**
 * Email Service Class
 * Provides email functionality using PHPMailer
 */

require_once 'PHPMailer-master/src/Exception.php';
require_once 'PHPMailer-master/src/PHPMailer.php';
require_once 'PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailService {
    private $mail;
    private $isConfigured = false;
    
    /**
     * Constructor - sets up PHPMailer with default configuration
     */
    public function __construct() {
        // Check if PHPMailer is available
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            error_log("PHPMailer not available. Email functionality will be limited.");
            return;
        }
        
        try {
            // Load the configuration first to ensure it's available
            require_once dirname(__FILE__) . '/config.php';
            
            $this->mail = new PHPMailer(true); // true enables exceptions
            
            // Server settings with more detailed logging
            $this->mail->isSMTP();
            $this->mail->SMTPDebug = 0; // 0 = off, 1 = client messages, 2 = client and server messages
            $this->mail->Debugoutput = function($str, $level) {
                error_log("PHPMailer Debug: $str");
            };
            
            // Get SMTP settings from config
            $this->mail->Host       = $this->getConfig('SMTP_HOST', 'smtp.example.com');
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = $this->getConfig('SMTP_USERNAME', 'user@example.com');
            $this->mail->Password   = $this->getConfig('SMTP_PASSWORD', 'password');
            $this->mail->SMTPSecure = $this->getConfig('SMTP_ENCRYPTION', PHPMailer::ENCRYPTION_STARTTLS);
            $this->mail->Port       = intval($this->getConfig('SMTP_PORT', 587));
            
            // Fix for SSL certificate verification issue
            $this->mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            $this->mail->setFrom($this->getConfig('EMAIL_FROM', 'noreply@cyberwise.com'), $this->getConfig('EMAIL_FROM_NAME', 'CyberWise'));
            
            // Log successful configuration
            error_log("PHPMailer configured successfully: {$this->mail->Host}:{$this->mail->Port}");
            $this->isConfigured = true;
        } catch (Exception $e) {
            error_log("PHPMailer initialization error: " . $e->getMessage());
        }
    }
    
    /**
     * Get configuration value from environment or use default
     */
    private function getConfig($key, $default = null) {
        global $config; // Access the global config variable
        
        // Try to get from environment variable
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }
        
        // Check if there's a config.php file with these settings
        if (isset($config) && isset($config[$key])) {
            return $config[$key];
        }
        
        return $default;
    }
    
    /**
     * Send an email
     * 
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $message Email body (plain text)
     * @param string $htmlMessage Optional HTML version of the message
     * @return array Success status and any error message
     */
    public function sendEmail($to, $subject, $message, $htmlMessage = '') {
        // If PHPMailer isn't configured, fall back to mail()
        if (!$this->isConfigured) {
            error_log("PHPMailer not configured, using fallback method");
            return $this->sendWithFallback($to, $subject, $message);
        }
        
        try {
            // Reset recipients
            $this->mail->clearAllRecipients();
            
            // Recipients
            $this->mail->addAddress($to);
            
            // Content
            $this->mail->isHTML(!empty($htmlMessage));
            $this->mail->Subject = $subject;
            
            if (!empty($htmlMessage)) {
                $this->mail->Body = $htmlMessage;
                $this->mail->AltBody = $message;
            } else {
                $this->mail->Body = $message;
            }
            
            error_log("Attempting to send email to: $to with subject: $subject");
            $success = $this->mail->send();
            if ($success) {
                error_log("Email sent successfully to: $to");
            }
            return ['success' => $success, 'error' => ''];
            
        } catch (Exception $e) {
            $errorMsg = "Failed to send email to $to: " . $e->getMessage();
            error_log($errorMsg);
            
            // Try the fallback method if PHPMailer fails
            error_log("Trying fallback email method");
            return $this->sendWithFallback($to, $subject, $message);
        }
    }
    
    /**
     * Fallback to PHP's mail() function if PHPMailer fails
     */
    private function sendWithFallback($to, $subject, $message) {
        $headers = 'From: ' . $this->getConfig('EMAIL_FROM', 'noreply@cyberwise.com') . "\r\n";
        $headers .= 'Reply-To: ' . $this->getConfig('EMAIL_FROM', 'noreply@cyberwise.com') . "\r\n";
        $headers .= 'X-Mailer: PHP/' . phpversion();
        
        $success = @mail($to, $subject, $message, $headers);
        
        if (!$success) {
            error_log("Failed to send email using fallback method to: $to");
            return ['success' => false, 'error' => 'Failed to send email'];
        }
        
        error_log("Email sent via fallback method to: $to");
        return ['success' => true, 'error' => ''];
    }
    
    /**
     * Send a password reset email
     */
    public function sendPasswordResetEmail($to, $username, $resetLink) {
        $subject = "CyberWise Password Reset";
        
        // Plain text version
        $message = "Hello $username,\n\n";
        $message .= "You recently requested to reset your password for your CyberWise account. Click the link below to reset it.\n\n";
        $message .= "$resetLink\n\n";
        $message .= "This link is valid for 1 hour. If you did not request a password reset, please ignore this email.\n\n";
        $message .= "Regards,\nThe CyberWise Team";
        
        // HTML version
        $htmlMessage = "
        <html>
        <head>
            <title>CyberWise Password Reset</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #1d1d1d; color: #fff; padding: 20px; text-align: center; }
                .header h1 { color: #FC6A0A; margin: 0; }
                .content { padding: 20px; }
                .button { display: inline-block; background-color: #FC6A0A; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
                .footer { font-size: 12px; color: #777; margin-top: 30px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>CyberWise</h1>
                </div>
                <div class='content'>
                    <p>Hello $username,</p>
                    <p>You recently requested to reset your password for your CyberWise account. Click the button below to reset it:</p>
                    <p style='text-align: center;'>
                        <a href='$resetLink' class='button'>Reset Password</a>
                    </p>
                    <p>This link is valid for 1 hour. If you did not request a password reset, please ignore this email.</p>
                    <p>Regards,<br>The CyberWise Team</p>
                    <div class='footer'>
                        <p>If the button above doesn't work, copy and paste this link into your browser:</p>
                        <p>$resetLink</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        return $this->sendEmail($to, $subject, $message, $htmlMessage);
    }

    /**
     * Debug method to get sanitized config for logging purposes
     * 
     * @param string $key The configuration key to retrieve
     * @return mixed The configuration value or boolean for existence check
     */
    public function getDebugConfig($key) {
        if (!$this->isConfigured || !isset($this->mail)) {
            return null;
        }
        
        switch ($key) {
            case 'host':
                return $this->mail->Host;
            case 'username':
                // Return true if exists, false if not
                return !empty($this->mail->Username);
            case 'password':
                // Return true if exists, false if not
                return !empty($this->mail->Password);
            default:
                return null;
        }
    }

    /**
     * Test the SMTP connection without sending an email
     * 
     * @return array Connection test results
     */
    public function testConnection() {
        if (!$this->isConfigured) {
            return ['success' => false, 'error' => 'PHPMailer not configured'];
        }
        
        try {
            // Try to connect to SMTP server
            $this->mail->SMTPDebug = SMTP::DEBUG_CONNECTION;
            ob_start();
            $success = $this->mail->smtpConnect();
            $debugOutput = ob_get_clean();
            
            if ($success) {
                $this->mail->smtpClose();
                return ['success' => true, 'error' => '', 'debug' => $debugOutput];
            } else {
                return ['success' => false, 'error' => 'Failed to connect to SMTP server', 'debug' => $debugOutput];
            }
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        } finally {
            // Reset debug level
            $this->mail->SMTPDebug = 0;
        }
    }
}
?>