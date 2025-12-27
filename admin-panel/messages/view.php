<?php
require_once '../../config/config.php';
$pageTitle = 'View Message';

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

// Mark as read
if(!$message['is_read']) {
    $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $stmt->execute([$id]);
    $message['is_read'] = 1;
}

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Message Details</h1>
        <p class="text-muted mb-0">
            <i class="fas fa-clock me-1"></i>
            Received on <?php echo date('l, F j, Y \a\t g:i A', strtotime($message['created_at'])); ?>
        </p>
    </div>
    <div>
        <a href="index.php" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i>Back to Inbox
        </a>
        <a href="delete.php?id=<?php echo $message['id']; ?>" 
           class="btn btn-outline-danger delete-btn">
            <i class="fas fa-trash me-2"></i>Delete
        </a>
    </div>
</div>

<?php showMessage(); ?>

<div class="row">
    <div class="col-lg-8">
        <!-- Message Content -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <?php echo $message['subject'] ?: 'No Subject'; ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="message-header mb-4 pb-3 border-bottom">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="avatar-circle bg-primary text-white">
                                <?php echo strtoupper(substr($message['name'], 0, 1)); ?>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1"><?php echo $message['name']; ?></h6>
                            <p class="mb-1 text-muted small">
                                <i class="fas fa-envelope me-2"></i>
                                <a href="mailto:<?php echo $message['email']; ?>">
                                    <?php echo $message['email']; ?>
                                </a>
                            </p>
                            <?php if($message['phone']): ?>
                            <p class="mb-0 text-muted small">
                                <i class="fas fa-phone me-2"></i>
                                <a href="tel:<?php echo $message['phone']; ?>">
                                    <?php echo $message['phone']; ?>
                                </a>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="message-body">
                    <p style="white-space: pre-wrap; line-height: 1.8;"><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Quick Reply -->
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-reply text-primary me-2"></i>
                    Quick Reply
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Click the email address above to send a reply using your default email client.
                </div>
                
                <div class="d-grid gap-2">
                    <a href="mailto:<?php echo $message['email']; ?>?subject=Re: <?php echo urlencode($message['subject'] ?: 'Your inquiry'); ?>" 
                       class="btn btn-primary">
                        <i class="fas fa-envelope me-2"></i>
                        Reply via Email
                    </a>
                    <?php if($message['phone']): ?>
                    <a href="tel:<?php echo $message['phone']; ?>" class="btn btn-outline-success">
                        <i class="fas fa-phone me-2"></i>
                        Call <?php echo $message['phone']; ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Message Info -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Message Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Status</small>
                    <?php if($message['is_read']): ?>
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i>Read
                        </span>
                    <?php else: ?>
                        <span class="badge bg-warning">
                            <i class="fas fa-circle me-1"></i>Unread
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Received</small>
                    <strong><?php echo date('M j, Y', strtotime($message['created_at'])); ?></strong>
                    <br>
                    <small class="text-muted"><?php echo date('g:i A', strtotime($message['created_at'])); ?></small>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Message ID</small>
                    <code>#<?php echo str_pad($message['id'], 5, '0', STR_PAD_LEFT); ?></code>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button onclick="window.print()" class="btn btn-outline-primary">
                        <i class="fas fa-print me-2"></i>Print
                    </button>
                    <a href="delete.php?id=<?php echo $message['id']; ?>" 
                       class="btn btn-outline-danger delete-btn">
                        <i class="fas fa-trash me-2"></i>Delete Message
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 600;
}

@media print {
    .btn, .card-header, nav, .sidebar {
        display: none !important;
    }
}
</style>

<?php include '../includes/footer.php'; ?>