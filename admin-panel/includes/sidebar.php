<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0">
            <i class="fas fa-user-shield"></i>
            Admin Panel
        </h4>
    </div>
    
    <ul class="sidebar-menu">
        <li class="<?php echo ($current_page == 'index.php' && $current_dir == 'admin-panel') ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/admin-panel/index.php">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li class="menu-header">Content Management</li>
        
        <li class="<?php echo $current_dir == 'services' ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/admin-panel/services/index.php">
                <i class="fas fa-briefcase"></i>
                <span>Services</span>
            </a>
        </li>
        
        <li class="<?php echo $current_dir == 'resources' ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/admin-panel/resources/index.php">
                <i class="fas fa-book"></i>
                <span>Resources</span>
            </a>
        </li>
        
        <li class="menu-header">Communication</li>
        
        <li class="<?php echo $current_dir == 'messages' ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/admin-panel/messages/index.php">
                <i class="fas fa-envelope"></i>
                <span>Messages</span>
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
                $unread_count = $stmt->fetchColumn();
                if($unread_count > 0):
                ?>
                <span class="badge bg-danger ms-auto"><?php echo $unread_count; ?></span>
                <?php endif; ?>
            </a>
        </li>
         <!-- NEW: Subscribers Menu -->
        <li class="<?php echo $current_dir == 'subscribers' ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/admin-panel/subscribers/index.php">
                <i class="fas fa-users"></i>
                <span>Subscribers</span>
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) FROM subscribers WHERE status = 'active'");
                $subscriber_count = $stmt->fetchColumn();
                if($subscriber_count > 0):
                ?>
                <span class="badge bg-success ms-auto"><?php echo $subscriber_count; ?></span>
                <?php endif; ?>
            </a>
        </li>
    </ul>
    
    <div class="sidebar-footer">
        <a href="<?php echo SITE_URL; ?>/admin-panel/logout.php" class="btn btn-danger btn-sm w-100">
            <i class="fas fa-sign-out-alt me-2"></i>Logout
        </a>
    </div>
</aside>