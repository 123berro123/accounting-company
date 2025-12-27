<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <!-- Logo/Brand -->
        <a class="navbar-brand d-flex align-items-center" href="<?php echo SITE_URL; ?>">
            <img src="<?php echo SITE_URL; ?>/assets/images/logo.jpeg" 
                 alt="Logo" 
                 height="40" 
                 class="d-inline-block align-top me-2"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
            <span style="display:none; font-weight:bold; font-size:1.3rem; color:#0066cc;">
                <?php echo getSetting('site_name_en'); ?>
            </span>
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0 shadow-none" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" 
                aria-controls="navbarNav" 
                aria-expanded="false" 
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>">
                        <i class="fas fa-home me-1"></i>
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>/about.php">
                        <i class="fas fa-info-circle me-1"></i>
                        <span>About Us</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' || basename($_SERVER['PHP_SELF']) == 'service-detail.php' ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>/services.php">
                        <i class="fas fa-briefcase me-1"></i>
                        <span>Services</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'resources.php' ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>/resources.php">
                        <i class="fas fa-book me-1"></i>
                        <span>Resources</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>/contact.php">
                        <i class="fas fa-envelope me-1"></i>
                        <span>Contact</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>