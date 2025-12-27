<?php
require_once 'config/config.php';

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Log errors to help debug
function logError($message) {
    error_log(date('[Y-m-d H:i:s] ') . $message . "\n", 3, 'subscribe_errors.log');
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        
        // Validation
        if(empty($email)) {
            echo json_encode(['success' => false, 'message' => 'Email is required']);
            exit;
        }
        
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address']);
            exit;
        }
        
        // Check if already subscribed
        $stmt = $pdo->prepare("SELECT * FROM subscribers WHERE email = ?");
        $stmt->execute([$email]);
        $existing = $stmt->fetch();
        
        if($existing) {
            if($existing['status'] == 'active') {
                echo json_encode(['success' => false, 'message' => 'This email is already subscribed!']);
                exit;
            } elseif($existing['status'] == 'unsubscribed') {
                // Reactivate subscription
                $stmt = $pdo->prepare("UPDATE subscribers SET status = 'active', subscribed_at = NOW(), unsubscribed_at = NULL WHERE email = ?");
                if($stmt->execute([$email])) {
                    echo json_encode(['success' => true, 'message' => 'Welcome back! Your subscription has been reactivated.']);
                } else {
                    logError("Failed to reactivate: " . implode(", ", $stmt->errorInfo()));
                    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
                }
                exit;
            }
        }
        
        // Add new subscriber
        $stmt = $pdo->prepare("INSERT INTO subscribers (email, status, subscribed_at) VALUES (?, 'active', NOW())");
        
        if($stmt->execute([$email])) {
            // Try to send welcome email (don't fail if email doesn't send)
            try {
                $to = $email;
                $subject = "Welcome to " . getSetting('site_name_en') . " Newsletter!";
                
                $message = "
                <!DOCTYPE html>
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                        .button { display: inline-block; background: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h1>Welcome to " . getSetting('site_name_en') . "!</h1>
                        </div>
                        <div class='content'>
                            <h2>Thank you for subscribing!</h2>
                            <p>You've successfully subscribed to our newsletter. You'll now receive updates about:</p>
                            <ul>
                                <li>New accounting and tax services</li>
                                <li>Free resources and templates</li>
                                <li>Important tax deadlines and updates</li>
                                <li>Expert tips and advice</li>
                            </ul>
                            <p>We promise to send you only valuable content and never spam.</p>
                            <div style='text-align: center;'>
                                <a href='" . SITE_URL . "' class='button'>Visit Our Website</a>
                            </div>
                        </div>
                        <div class='footer'>
                            <p>You're receiving this email because you subscribed to our newsletter.</p>
                            <p><a href='" . SITE_URL . "/unsubscribe.php?email=" . urlencode($email) . "'>Unsubscribe</a></p>
                        </div>
                    </div>
                </body>
                </html>
                ";
                
                $headers = "From: " . getSetting('site_name_en') . " <" . getSetting('company_email') . ">\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                
                @mail($to, $subject, $message, $headers);
            } catch(Exception $e) {
                logError("Email sending failed: " . $e->getMessage());
                // Continue anyway - subscription was successful
            }
            
            echo json_encode(['success' => true, 'message' => 'Thank you for subscribing! Welcome to our newsletter.']);
        } else {
            logError("Insert failed: " . implode(", ", $stmt->errorInfo()));
            echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
        }
        
    } catch(Exception $e) {
        logError("Exception: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>