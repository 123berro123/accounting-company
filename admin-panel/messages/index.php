<?php
require_once '../../config/config.php';
$pageTitle = 'Messages';

// Get filter
$filter = $_GET['filter'] ?? 'all';

// Get messages
if($filter == 'unread') {
    $stmt = $pdo->query("SELECT * FROM contact_messages WHERE is_read = 0 ORDER BY created_at DESC");
} elseif($filter == 'read') {
    $stmt = $pdo->query("SELECT * FROM contact_messages WHERE is_read = 1 ORDER BY created_at DESC");
} else {
    $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
}
$messages = $stmt->fetchAll();

// Get counts
$total_count = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$unread_count = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();
$read_count = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 1")->fetchColumn();

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Messages</h1>
        <p class="text-muted mb-0">Contact form submissions from website visitors</p>
    </div>
</div>

<?php showMessage(); ?>

<!-- Filter Tabs -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="?filter=all" class="text-decoration-none">
            <div class="card shadow-sm <?php echo $filter == 'all' ? 'border-primary' : ''; ?>">
                <div class="card-body text-center">
                    <i class="fas fa-envelope fa-2x text-primary mb-2"></i>
                    <h3 class="mb-0"><?php echo $total_count; ?></h3>
                    <p class="mb-0 text-muted">All Messages</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-4">
        <a href="?filter=unread" class="text-decoration-none">
            <div class="card shadow-sm <?php echo $filter == 'unread' ? 'border-warning' : ''; ?>">
                <div class="card-body text-center">
                    <i class="fas fa-envelope fa-2x text-warning mb-2"></i>
                    <h3 class="mb-0"><?php echo $unread_count; ?></h3>
                    <p class="mb-0 text-muted">Unread</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-4">
        <a href="?filter=read" class="text-decoration-none">
            <div class="card shadow-sm <?php echo $filter == 'read' ? 'border-success' : ''; ?>">
                <div class="card-body text-center">
                    <i class="fas fa-envelope-open fa-2x text-success mb-2"></i>
                    <h3 class="mb-0"><?php echo $read_count; ?></h3>
                    <p class="mb-0 text-muted">Read</p>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Messages Table -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <?php if(count($messages) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50"></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th width="150">Date</th>
                        <th width="120" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($messages as $message): ?>
                    <tr class="<?php echo !$message['is_read'] ? 'table-warning' : ''; ?>" 
                        style="cursor: pointer;"
                        onclick="window.location='view.php?id=<?php echo $message['id']; ?>'">
                        <td class="text-center">
                            <?php if(!$message['is_read']): ?>
                                <i class="fas fa-circle text-warning" data-bs-toggle="tooltip" title="Unread"></i>
                            <?php else: ?>
                                <i class="far fa-circle text-muted" data-bs-toggle="tooltip" title="Read"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong class="<?php echo !$message['is_read'] ? 'fw-bold' : ''; ?>">
                                <?php echo $message['name']; ?>
                            </strong>
                            <?php if($message['phone']): ?>
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-phone me-1"></i><?php echo $message['phone']; ?>
                            </small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="mailto:<?php echo $message['email']; ?>" 
                               class="text-decoration-none"
                               onclick="event.stopPropagation()">
                                <?php echo $message['email']; ?>
                            </a>
                        </td>
                        <td>
                            <?php if($message['subject']): ?>
                                <?php echo substr($message['subject'], 0, 50); ?>
                                <?php echo strlen($message['subject']) > 50 ? '...' : ''; ?>
                            <?php else: ?>
                                <em class="text-muted">No subject</em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small class="text-muted">
                                <?php echo date('M j, Y', strtotime($message['created_at'])); ?>
                                <br>
                                <?php echo date('g:i A', strtotime($message['created_at'])); ?>
                            </small>
                        </td>
                       <td class="text-center">
    <div class="btn-group btn-group-sm">
        <a href="reply.php?id=<?php echo $message['id']; ?>" 
           class="btn btn-outline-success"
           data-bs-toggle="tooltip" 
           title="Reply"
           onclick="event.stopPropagation()">
            <i class="fas fa-reply"></i>
        </a>
        <a href="view.php?id=<?php echo $message['id']; ?>" 
           class="btn btn-outline-primary"
           data-bs-toggle="tooltip" 
           title="View"
           onclick="event.stopPropagation()">
            <i class="fas fa-eye"></i>
        </a>
        <a href="delete.php?id=<?php echo $message['id']; ?>" 
           class="btn btn-outline-danger delete-btn"
           data-bs-toggle="tooltip" 
           title="Delete"
           onclick="event.stopPropagation()">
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
            <i class="fas fa-inbox"></i>
            <p>No messages found</p>
            <?php if($filter != 'all'): ?>
            <a href="index.php" class="btn btn-outline-primary mt-3">
                View All Messages
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>