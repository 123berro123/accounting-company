<?php
require_once '../../config/config.php';
$pageTitle = 'Manage Services';

// Get all services
$stmt = $pdo->query("SELECT * FROM services ORDER BY display_order, created_at DESC");
$services = $stmt->fetchAll();

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Manage Services</h1>
        <p class="text-muted mb-0">Add, edit, or remove services</p>
    </div>
    <a href="add.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Service
    </a>
</div>

<?php showMessage(); ?>

<!-- Services Table -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <?php if(count($services) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Service Name</th>
                        <th width="120">Status</th>
                        <th width="100">Order</th>
                        <th width="150">Created</th>
                        <th width="180" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($services as $index => $service): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td>
                            <strong><?php echo $service['title_en']; ?></strong>
                            <br>
                            <small class="text-muted"><?php echo $service['title_ar']; ?></small>
                        </td>
                        <td>
                            <?php if($service['is_active']): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-primary"><?php echo $service['display_order']; ?></span>
                        </td>
                        <td>
                            <small class="text-muted">
                                <?php echo date('M j, Y', strtotime($service['created_at'])); ?>
                            </small>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="edit.php?id=<?php echo $service['id']; ?>" 
                                   class="btn btn-outline-primary"
                                   data-bs-toggle="tooltip" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $service['id']; ?>" 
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
            <i class="fas fa-briefcase"></i>
            <p>No services found</p>
            <a href="add.php" class="btn btn-primary mt-3">
                <i class="fas fa-plus me-2"></i>Add Your First Service
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>