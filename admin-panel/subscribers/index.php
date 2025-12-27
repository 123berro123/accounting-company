<?php
require_once '../../config/config.php';
$pageTitle = 'Subscribers';

// Get filter
$filter = $_GET['filter'] ?? 'all';

// Get subscribers
if($filter == 'active') {
    $stmt = $pdo->query("SELECT * FROM subscribers WHERE status = 'active' ORDER BY subscribed_at DESC");
} elseif($filter == 'unsubscribed') {
    $stmt = $pdo->query("SELECT * FROM subscribers WHERE status = 'unsubscribed' ORDER BY unsubscribed_at DESC");
} else {
    $stmt = $pdo->query("SELECT * FROM subscribers ORDER BY subscribed_at DESC");
}
$subscribers = $stmt->fetchAll();

// Get counts
$total_count = $pdo->query("SELECT COUNT(*) FROM subscribers")->fetchColumn();
$active_count = $pdo->query("SELECT COUNT(*) FROM subscribers WHERE status = 'active'")->fetchColumn();
$unsubscribed_count = $pdo->query("SELECT COUNT(*) FROM subscribers WHERE status = 'unsubscribed'")->fetchColumn();

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Newsletter Subscribers</h1>
        <p class="text-muted mb-0">Manage your email subscribers</p>
    </div>
    <div>
        <a href="send-announcement.php" class="btn btn-primary me-2">
            <i class="fas fa-paper-plane me-2"></i>Send Announcement
        </a>
        <a href="export.php" class="btn btn-success">
            <i class="fas fa-download me-2"></i>Export CSV
        </a>
    </div>
</div>

<?php showMessage(); ?>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="?filter=all" class="text-decoration-none">
            <div class="card shadow-sm <?php echo $filter == 'all' ? 'border-primary' : ''; ?>">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x text-primary mb-2"></i>
                    <h3 class="mb-0"><?php echo $total_count; ?></h3>
                    <p class="mb-0 text-muted">Total Subscribers</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-4">
        <a href="?filter=active" class="text-decoration-none">
            <div class="card shadow-sm <?php echo $filter == 'active' ? 'border-success' : ''; ?>">
                <div class="card-body text-center">
                    <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                    <h3 class="mb-0"><?php echo $active_count; ?></h3>
                    <p class="mb-0 text-muted">Active</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-4">
        <a href="?filter=unsubscribed" class="text-decoration-none">
            <div class="card shadow-sm <?php echo $filter == 'unsubscribed' ? 'border-danger' : ''; ?>">
                <div class="card-body text-center">
                    <i class="fas fa-user-times fa-2x text-danger mb-2"></i>
                    <h3 class="mb-0"><?php echo $unsubscribed_count; ?></h3>
                    <p class="mb-0 text-muted">Unsubscribed</p>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Subscribers Table -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <?php if(count($subscribers) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Email</th>
                        <th width="120">Status</th>
                        <th width="150">Subscribed</th>
                        <th width="150">Unsubscribed</th>
                        <th width="120" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($subscribers as $index => $subscriber): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td>
                            <i class="fas fa-envelope text-muted me-2"></i>
                            <?php echo $subscriber['email']; ?>
                        </td>
                        <td>
                            <?php if($subscriber['status'] == 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Unsubscribed</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small class="text-muted">
                                <?php echo date('M j, Y', strtotime($subscriber['subscribed_at'])); ?>
                            </small>
                        </td>
                        <td>
                            <?php if($subscriber['unsubscribed_at']): ?>
                                <small class="text-muted">
                                    <?php echo date('M j, Y', strtotime($subscriber['unsubscribed_at'])); ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="delete.php?id=<?php echo $subscriber['id']; ?>" 
                                   class="btn btn-outline-danger delete-btn"
                                   data-bs-toggle="tooltip" 
                                   title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <p>No subscribers found</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>