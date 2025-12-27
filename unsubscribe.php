<?php
require_once 'config/config.php';
$pageTitle = 'Unsubscribe - ' . getSetting('site_name_en');

$message = '';
$email_param = $_GET['email'] ?? '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = clean($_POST['email']);
    
    if(!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare("UPDATE subscribers SET status = 'unsubscribed', unsubscribed_at = NOW() WHERE email = ?");
        
        if($stmt->execute([$email])) {
            if($stmt->rowCount() > 0) {
                $message = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>You have been successfully unsubscribed from our newsletter.</div>';
            } else {
                $message = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>Email not found in our subscriber list.</div>';
            }
        } else {
            $message = '<div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>An error occurred. Please try again.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>Please enter a valid email address.</div>';
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Unsubscribe from Newsletter</h1>
        <p class="lead">We're sorry to see you go</p>
    </div>
</section>

<!-- Unsubscribe Form -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <?php if($message): ?>
                            <?php echo $message; ?>
                            
                            <?php if(strpos($message, 'success') !== false): ?>
                            <div class="text-center mt-4">
                                <p class="text-muted">You will no longer receive our newsletter emails.</p>
                                <a href="<?php echo SITE_URL; ?>" class="btn btn-primary">
                                    <i class="fas fa-home me-2"></i>Back to Homepage
                                </a>
                            </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <h4 class="card-title mb-4">
                                <i class="fas fa-envelope-open-text text-primary me-2"></i>
                                Unsubscribe
                            </h4>
                            
                            <p class="text-muted">
                                Enter your email address to unsubscribe from our newsletter.
                            </p>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" 
                                           name="email" 
                                           class="form-control form-control-lg" 
                                           value="<?php echo htmlspecialchars($email_param); ?>"
                                           placeholder="your@email.com"
                                           required>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-danger btn-lg">
                                        <i class="fas fa-times-circle me-2"></i>Unsubscribe
                                    </button>
                                    <a href="<?php echo SITE_URL; ?>" class="btn btn-outline-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </form>
                            
                            <div class="alert alert-info mt-4">
                                <small>
                                    <i class="fas fa-info-circle me-1"></i>
                                    Changed your mind? You can always subscribe again from our website footer.
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>