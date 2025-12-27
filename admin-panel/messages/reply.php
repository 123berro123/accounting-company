<?php
require_once '../../config/config.php';
$pageTitle = 'Reply to Message';

$id = $_GET['id'] ?? 0;

if(!$id) {
    redirect('/admin-panel/messages/index.php');
}

// Get message
$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);
$message = $stmt->fetch();

if(!$message) {
    setMessage("Message not found", 'error');
    redirect('/admin-panel/messages/index.php');
}

$errors = [];
$success = false;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reply_subject = clean($_POST['reply_subject']);
    $reply_message = $_POST['reply_message']; // Don't clean this - we need line breaks
    $from_email = getSetting('company_email');
    $from_name = getSetting('site_name_en');
    
    // Validation
    if(empty($reply_subject)) $errors[] = "Subject is required";
    if(empty($reply_message)) $errors[] = "Message is required";
    
    if(empty($errors)) {
        // Prepare email
        $to = $message['email'];
        $subject = $reply_subject;
        
        // Email headers
        $headers = "From: {$from_name} <{$from_email}>\r\n";
        $headers .= "Reply-To: {$from_email}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        // Email body (HTML)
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
                    padding: 30px 20px;
                    text-align: center;
                }
                .header h2 {
                    margin: 0;
                    font-size: 24px;
                }
                .content {
                    padding: 30px 20px;
                    background: #f9f9f9;
                }
                .message-box {
                    background: white;
                    padding: 20px;
                    border-radius: 8px;
                    margin: 20px 0;
                    border-left: 4px solid #667eea;
                    white-space: pre-wrap;
                    word-wrap: break-word;
                }
                .signature {
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 2px solid #e0e0e0;
                }
                .original-message {
                    margin-top: 40px;
                    padding: 20px;
                    background: #f5f5f5;
                    border-radius: 8px;
                    font-size: 14px;
                    color: #666;
                }
                .original-message-header {
                    font-weight: bold;
                    margin-bottom: 10px;
                    color: #333;
                }
                .footer {
                    background: #2d3748;
                    color: white;
                    padding: 20px;
                    text-align: center;
                    font-size: 12px;
                }
                .footer a {
                    color: #667eea;
                    text-decoration: none;
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'>
                    <h2>{$from_name}</h2>
                    <p style='margin: 5px 0 0 0; opacity: 0.9;'>Professional Accounting Services</p>
                </div>
                
                <div class='content'>
                    <p style='margin-top: 0;'>Dear <strong>{$message['name']}</strong>,</p>
                    
                    <div class='message-box'>" . nl2br(htmlspecialchars($reply_message)) . "</div>
                    
                    <div class='signature'>
                        <p style='margin: 0;'><strong>Best regards,</strong></p>
                        <p style='margin: 5px 0 0 0;'>{$from_name}</p>
                        <p style='margin: 5px 0 0 0; font-size: 14px; color: #666;'>
                            Email: {$from_email}<br>
                            Phone: " . getSetting('company_phone') . "<br>
                            " . getSetting('company_address_en') . "
                        </p>
                    </div>
                    
                    <div class='original-message'>
                        <div class='original-message-header'>
                            ──── Original Message ────
                        </div>
                        <p style='margin: 5px 0;'><strong>From:</strong> {$message['name']} ({$message['email']})</p>
                        <p style='margin: 5px 0;'><strong>Date:</strong> " . date('F j, Y \a\t g:i A', strtotime($message['created_at'])) . "</p>
                        <p style='margin: 5px 0;'><strong>Subject:</strong> " . ($message['subject'] ?: 'No subject') . "</p>
                        <hr style='border: none; border-top: 1px solid #ddd; margin: 15px 0;'>
                        <p style='white-space: pre-wrap; word-wrap: break-word;'>" . nl2br(htmlspecialchars($message['message'])) . "</p>
                    </div>
                </div>
                
                <div class='footer'>
                    <p style='margin: 0 0 10px 0;'>&copy; " . date('Y') . " {$from_name}. All rights reserved.</p>
                    <p style='margin: 0;'>This email was sent in response to your inquiry.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Send email
        if(mail($to, $subject, $email_body, $headers)) {
            // Mark original message as read
            $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
            $stmt->execute([$id]);
            
            setMessage("Reply sent successfully to {$message['email']}!", 'success');
            $success = true;
        } else {
            $errors[] = "Failed to send email. Please check your server's email configuration.";
        }
    }
}

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-reply text-primary me-2"></i>
            Reply to Message
        </h1>
        <p class="text-muted mb-0">
            Replying to: <strong><?php echo $message['name']; ?></strong> 
            (<?php echo $message['email']; ?>)
        </p>
    </div>
    <div>
        <a href="view.php?id=<?php echo $message['id']; ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Message
        </a>
    </div>
</div>

<?php if($success): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle me-2"></i>
    <strong>Email sent successfully!</strong> 
    <p class="mb-0 mt-2">Your reply has been sent to <strong><?php echo $message['email']; ?></strong></p>
    <hr>
    <div class="mt-3">
        <a href="index.php" class="btn btn-success me-2">
            <i class="fas fa-inbox me-1"></i>Back to Inbox
        </a>
        <a href="view.php?id=<?php echo $message['id']; ?>" class="btn btn-outline-success me-2">
            <i class="fas fa-eye me-1"></i>View Original Message
        </a>
        <a href="reply.php?id=<?php echo $message['id']; ?>" class="btn btn-outline-primary">
            <i class="fas fa-reply me-1"></i>Send Another Reply
        </a>
    </div>
</div>
<?php endif; ?>

<?php if(!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Failed to send email:</strong>
    <ul class="mb-0 mt-2">
        <?php foreach($errors as $error): ?>
        <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if(!$success): ?>
<!-- Reply Form -->
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="" class="needs-validation" novalidate>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Compose Reply</h5>
                </div>
                <div class="card-body">
                    <!-- To -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-user me-2 text-muted"></i>To
                        </label>
                        <input type="text" 
                               class="form-control bg-light" 
                               value="<?php echo $message['name']; ?> <<?php echo $message['email']; ?>>"
                               readonly>
                    </div>
                    
                    <!-- Subject -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-tag me-2 text-muted"></i>Subject *
                        </label>
                        <input type="text" 
                               name="reply_subject" 
                               class="form-control" 
                               value="<?php echo $_POST['reply_subject'] ?? 'Re: ' . ($message['subject'] ?: 'Your inquiry'); ?>"
                               required>
                    </div>
                    
                    <!-- Message -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-comment me-2 text-muted"></i>Message *
                        </label>
                        <textarea name="reply_message" 
                                  class="form-control" 
                                  rows="15"
                                  placeholder="Type your reply here..."
                                  style="font-family: inherit;"
                                  required><?php echo $_POST['reply_message'] ?? "Hello {$message['name']},

Thank you for contacting us. 



Best regards,
" . getSetting('site_name_en'); ?></textarea>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            The original message will be automatically included at the bottom of your reply.
                        </small>
                    </div>
                    
                    <!-- Actions -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Send Reply
                        </button>
                        <a href="view.php?id=<?php echo $message['id']; ?>" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Original Message Preview -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">
                    <i class="fas fa-envelope text-primary me-2"></i>
                    Original Message
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">From</small>
                    <strong><?php echo $message['name']; ?></strong>
                    <br>
                    <a href="mailto:<?php echo $message['email']; ?>" class="small text-decoration-none">
                        <?php echo $message['email']; ?>
                    </a>
                    <?php if($message['phone']): ?>
                    <br>
                    <a href="tel:<?php echo $message['phone']; ?>" class="small text-decoration-none">
                        <i class="fas fa-phone me-1"></i><?php echo $message['phone']; ?>
                    </a>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Date</small>
                    <small><?php echo date('M j, Y \a\t g:i A', strtotime($message['created_at'])); ?></small>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Subject</small>
                    <strong><?php echo $message['subject'] ?: 'No subject'; ?></strong>
                </div>
                
                <hr>
                
                <div>
                    <small class="text-muted d-block mb-2">Message Content</small>
                    <div class="bg-light p-3 rounded" 
                         style="max-height: 250px; overflow-y: auto; font-size: 0.9rem; line-height: 1.6; white-space: pre-wrap;">
<?php echo htmlspecialchars($message['message']); ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Email Configuration -->
        <div class="card shadow-sm bg-light">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-cog text-primary me-2"></i>
                    Email Settings
                </h6>
                <p class="small mb-2">
                    <strong>From Name:</strong><br>
                    <?php echo getSetting('site_name_en'); ?>
                </p>
                <p class="small mb-2">
                    <strong>From Email:</strong><br>
                    <?php echo getSetting('company_email'); ?>
                </p>
                <p class="small mb-2">
                    <strong>Reply-To:</strong><br>
                    <?php echo getSetting('company_email'); ?>
                </p>
                <hr>
                <p class="small text-muted mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    Make sure your server's PHP mail() function is configured properly.
                </p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>