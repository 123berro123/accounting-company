<?php
require_once '../config/config.php';
$pageTitle = 'Dashboard';

// Get statistics
// Get statistics
$stats = [
    'services' => $pdo->query("SELECT COUNT(*) FROM services WHERE is_active = 1")->fetchColumn(),
    'resources' => $pdo->query("SELECT COUNT(*) FROM resources WHERE is_active = 1")->fetchColumn(),
    'total_downloads' => $pdo->query("SELECT SUM(downloads_count) FROM resources")->fetchColumn(),
    'unread_messages' => $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn(),
    'active_subscribers' => $pdo->query("SELECT COUNT(*) FROM subscribers WHERE status = 'active'")->fetchColumn(),
];

// Get recent messages
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
$recent_messages = $stmt->fetchAll();

// Get recent resources
$stmt = $pdo->query("SELECT * FROM resources ORDER BY created_at DESC LIMIT 5");
$recent_resources = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Dashboard</h1>
        <p class="text-muted">Welcome back, <?php echo $current_user['full_name']; ?>!</p>
    </div>
    <div class="text-muted">
        <i class="fas fa-calendar me-2"></i><?php echo date('l, F j, Y'); ?>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card bg-primary">
            <div class="stat-icon">
                <i class="fas fa-briefcase"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['services']; ?></h3>
                <p>Active Services</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="stat-card bg-success">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['resources']; ?></h3>
                <p>Resources</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="stat-card bg-info">
            <div class="stat-icon">
                <i class="fas fa-download"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['total_downloads'] ?? 0; ?></h3>
                <p>Total Downloads</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="stat-card bg-warning">
            <div class="stat-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['unread_messages']; ?></h3>
                <p>Unread Messages</p>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-2">Newsletter Subscribers</h6>
                        <h2 class="mb-0">
                            <?php 
                            $active_subs = $pdo->query("SELECT COUNT(*) FROM subscribers WHERE status = 'active'")->fetchColumn();
                            echo $active_subs; 
                            ?>
                        </h2>
                        <p class="mb-0 small text-white-50">Active subscribers</p>
                    </div>
                    <div>
                        <i class="fas fa-users fa-4x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="<?php echo SITE_URL; ?>/admin-panel/subscribers/index.php" 
                       class="btn btn-light btn-sm">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Recent Activity -->
<div class="row g-4">
    <!-- Recent Messages -->
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-envelope text-primary me-2"></i>
                    Recent Messages
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if(count($recent_messages) > 0): ?>
                <div class="list-group list-group-flush">
                    <?php foreach($recent_messages as $message): ?>
                    <a href="<?php echo SITE_URL; ?>/admin-panel/messages/view.php?id=<?php echo $message['id']; ?>" 
                       class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 <?php echo $message['is_read'] ? '' : 'fw-bold'; ?>">
                                    <?php echo $message['name']; ?>
                                </h6>
                                <p class="mb-1 small text-muted">
                                    <?php echo substr($message['message'], 0, 50); ?>...
                                </p>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo date('M j, Y - g:i A', strtotime($message['created_at'])); ?>
                                </small>
                            </div>
                            <?php if(!$message['is_read']): ?>
                            <span class="badge bg-primary">New</span>
                            <?php endif; ?>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                    <p>No messages yet</p>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white text-center">
                <a href="<?php echo SITE_URL; ?>/admin-panel/messages/index.php" class="btn btn-sm btn-outline-primary">
                    View All Messages
                </a>
            </div>
        </div>
    </div>
    
    <!-- Recent Resources -->
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-book text-success me-2"></i>
                    Recent Resources
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if(count($recent_resources) > 0): ?>
                <div class="list-group list-group-flush">
                    <?php foreach($recent_resources as $resource): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?php echo $resource['title_en']; ?></h6>
                                <p class="mb-1 small text-muted">
                                    <i class="fas fa-download me-1"></i>
                                    <?php echo $resource['downloads_count']; ?> downloads
                                </p>
                                <small class="text-muted">
                                    <?php echo date('M j, Y', strtotime($resource['created_at'])); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-folder-open fa-3x mb-3 opacity-50"></i>
                    <p>No resources uploaded yet</p>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white text-center">
                <a href="<?php echo SITE_URL; ?>/admin-panel/resources/index.php" class="btn btn-sm btn-outline-success">
                    View All Resources
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>