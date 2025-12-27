<?php
require_once '../../config/config.php';
$pageTitle = 'Send Announcement';

// Get active subscribers count
$stmt = $pdo->query("SELECT COUNT(*) FROM subscribers WHERE status = 'active'");
$active_count = $stmt->fetchColumn();

$errors = [];
$success = false;
$sent_count = 0;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = clean($_POST['subject']);
    $message = $_POST['message']; // Keep formatting
    
    // Validation
    if(empty($subject)) $errors[] = "Subject is required";
    if(empty($message)) $errors[] = "Message is required";
    
    if(empty($errors)) {
        // Get all active subscribers
        $stmt = $pdo->query("SELECT email FROM subscribers WHERE status = 'active'");
        $subscribers = $stmt->fetchAll();
        
        $from_email = getSetting('company_email');
        $from_name = getSetting('site_name_en');
        
        // Email headers
        $headers = "From: {$from_name} <{$from_email}>\r\n";
        $headers .= "Reply-To: {$from_email}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        // HTML Email Template
        $email_body = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    line-height: 1.6;
                    color: #333;
                    margin: 0;
                    padding: 0;
                }
                .email-container {
                    max-width: 600px;
                    margin: 0 auto;
                    background: #ffffff;
                }
                .header {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 40px 20px;
                    text-align: center;
                }
                .header h1 {
                    margin: 0;
                    font-size: 28px;
                }
                .content {
                    padding: 40px 30px;
                    background: #f9f9f9;
                }
                .message-box {
                    background: white;
                    padding: 30px;
                    border-radius: 8px;
                    border-left: 4px solid #667eea;
                    white-space: pre-wrap;
                    word-wrap: break-word;
                    line-height: 1.8;
                }
                .footer {
                    background: #2d3748;
                    color: white;
                    padding: 30px 20px;
                    text-align: center;
                    font-size: 13px;
                }
                .footer a {
                    color: #667eea;
                    text-decoration: none;
                }
                .unsubscribe {
                    margin-top: 20px;
                    padding-top: 20px;
                    border-top: 1px solid rgba(255,255,255,0.2);
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'>
                    <h1>{$from_name}</h1>
                    <p style='margin: 5px 0 0 0; opacity: 0.9;'>Newsletter Update</p>
                </div>
                
                <div class='content'>
                    <div class='message-box'>" . nl2br(htmlspecialchars($message)) . "</div>
                </div>
                
                <div class='footer'>
                    <p style='margin: 0 0 10px 0;'>&copy; " . date('Y') . " {$from_name}. All rights reserved.</p>
                    <p style='margin: 0;'>
                        Email: {$from_email} | Phone: " . getSetting('company_phone') . "
                    </p>
                    <div class='unsubscribe'>
                        <p style='margin: 0;'>
                            Don't want to receive these emails? 
                            <a href='" . SITE_URL . "/unsubscribe.php?email=SUBSCRIBER_EMAIL'>Unsubscribe</a>
                        </p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Send to each subscriber
        foreach($subscribers as $subscriber) {
            $personalized_body = str_replace('SUBSCRIBER_EMAIL', urlencode($subscriber['email']), $email_body);
            
            if(mail($subscriber['email'], $subject, $personalized_body, $headers)) {
                $sent_count++;
            }
        }
        
        if($sent_count > 0) {
            setMessage("Announcement sent successfully to {$sent_count} subscribers!", 'success');
            $success = true;
        } else {
            $errors[] = "Failed to send emails. Please check your email configuration.";
        }
    }
}

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-paper-plane text-primary me-2"></i>
            Send Announcement
        </h1>
        <p class="text-muted mb-0">Send email to all active subscribers (<?php echo $active_count; ?>)</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Subscribers
    </a>
</div>

<?php if($success): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle me-2"></i>
    <strong>Success!</strong> Your announcement was sent to <strong><?php echo $sent_count; ?></strong> subscribers.
    <hr>
    <div class="mt-3">
        <a href="index.php" class="btn btn-success me-2">
            <i class="fas fa-users me-1"></i>View Subscribers
        </a>
        <a href="send-announcement.php" class="btn btn-outline-primary">
            <i class="fas fa-paper-plane me-1"></i>Send Another
        </a>
    </div>
</div>
<?php endif; ?>

<?php if(!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Error:</strong>
    <ul class="mb-0 mt-2">
        <?php foreach($errors as $error): ?>
        <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if(!$success): ?>
<!-- Send Form -->
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="" class="needs-validation" novalidate>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Compose Announcement</h5>
                </div>
                <div class="card-body">
                    <!-- Subject -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-tag me-2 text-muted"></i>Subject *
                        </label>
                        <input type="text" 
                               name="subject" 
                               class="form-control form-control-lg" 
                               value="<?php echo $_POST['subject'] ?? ''; ?>"
                               placeholder="e.g., New Tax Resources Available"
                               required>
                    </div>
                    
                    <!-- Message -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-comment me-2 text-muted"></i>Message *
                        </label>
                        <textarea name="message" 
                                  class="form-control" 
                                  rows="15"
                                  placeholder="Write your announcement here..."
                                  style="font-family: inherit;"
                                  required><?php echo $_POST['message'] ?? "Dear Subscriber,

We're excited to share some important updates with you!



Best regards,
" . getSetting('site_name_en') . " Team"; ?></textarea>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            This message will be sent to all active subscribers with a professional email template.
                        </small>
                    </div>
                    
                    <!-- Warning Box -->
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Important:</strong> This will send an email to <strong><?php echo $active_count; ?></strong> active subscribers. Make sure you review your message carefully before sending.
                    </div>
                    
                    <!-- Actions -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Send to <?php echo $active_count; ?> Subscribers
                        </button>
                        <a href="index.php" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Preview -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">
                    <i class="fas fa-eye text-primary me-2"></i>
                    Email Preview
                </h6>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-2">Your email will include:</p>
                <ul class="small">
                    <li>Professional header with company branding</li>
                    <li>Your custom message</li>
                    <li>Company contact information</li>
                    <li>Unsubscribe link</li>
                </ul>
            </div>
        </div>
        
        <!-- Tips -->
        <div class="card shadow-sm bg-light">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-lightbulb text-warning me-2"></i>
                    Email Tips
                </h6>
                <ul class="small mb-0">
                    <li class="mb-2">Keep subject lines short and clear</li>
                    <li class="mb-2">Personalize your message</li>
                    <li class="mb-2">Include a clear call-to-action</li>
                    <li class="mb-2">Proofread before sending</li>
                    <li class="mb-2">Don't spam - send only valuable content</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>