<!-- Floating WhatsApp Button -->
<a href="https://wa.me/961817130?text=Hello%20ClearBooks,%20I%20would%20like%20to%20inquire%20about%20your%20services" 
   class="whatsapp-float" 
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>
<style>
    /* ========================================
   FLOATING WHATSAPP BUTTON
======================================== */
.whatsapp-float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 30px;
    right: 30px;
    background-color: #25D366;
    color: #FFF;
    border-radius: 50px;
    text-align: center;
    font-size: 30px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-decoration: none;
    animation: pulse 2s infinite;
}

.whatsapp-float:hover {
    background-color: #128C7E;
    color: #FFF;
    transform: scale(1.1);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.5);
    animation: none;
}

.whatsapp-float i {
    margin-top: 3px;
}

/* Pulse animation */
@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
    }
    50% {
        box-shadow: 0 0 0 15px rgba(37, 211, 102, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
    }
}

/* Mobile adjustments */
@media (max-width: 768px) {
    .whatsapp-float {
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
        font-size: 25px;
    }
}

/* Print - hide WhatsApp button */
@media print {
    .whatsapp-float {
        display: none !important;
    }
}
</style>

<!-- Footer -->
<footer class="footer bg-dark text-white py-5 mt-auto">
    <div class="container">
        <div class="row g-4">
            <!-- Company Info -->
            <div class="col-lg-4 mb-4">
                <h5 class="fw-bold mb-3"><?php echo getSetting('site_name_en'); ?></h5>
                <p class="text-white-50">
                    Your trusted partner for professional accounting and tax services in Lebanon.
                </p>
                <div class="social-links mt-3">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-linkedin fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="fw-bold mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>/about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>/services.php" class="text-white-50 text-decoration-none">Services</a></li>
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>/resources.php" class="text-white-50 text-decoration-none">Resources</a></li>
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>/contact.php" class="text-white-50 text-decoration-none">Contact</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="fw-bold mb-3">Contact Us</h5>
                <ul class="list-unstyled text-white-50">
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <?php echo getSetting('company_address_en'); ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone me-2"></i>
                        <a href="tel:+961817130" class="text-white-50 text-decoration-none">
                            +961 81 713 0
                        </a>
                    </li>
                    <li class="mb-2">
                        <i class="fab fa-whatsapp me-2"></i>
                        <a href="https://wa.me/961817130" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="text-white-50 text-decoration-none">
                            WhatsApp: +961 81 713 0
                        </a>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        <a href="mailto:<?php echo getSetting('company_email'); ?>" class="text-white-50 text-decoration-none">
                            <?php echo getSetting('company_email'); ?>
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Newsletter Subscription -->
            <div class="col-lg-3 mb-4">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-envelope-open-text me-2"></i>
                    Newsletter
                </h5>
                <p class="text-white-50 small">
                    Subscribe to receive updates on our latest services and resources.
                </p>
                <form action="<?php echo SITE_URL; ?>/subscribe.php" method="POST" id="subscribeForm">
                    <div class="input-group mb-2">
                        <input type="email" 
                               name="email" 
                               class="form-control" 
                               placeholder="Your email" 
                               required>
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                    <small class="text-white-50">We respect your privacy.</small>
                </form>
                <div id="subscribeMessage" class="mt-2"></div>
            </div>
        </div>
        
        <hr class="border-secondary my-4">
        
        <!-- Copyright -->
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-white-50">
                    &copy; <?php echo date('Y'); ?> <?php echo getSetting('site_name_en'); ?>. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="<?php echo SITE_URL; ?>/unsubscribe.php" class="text-white-50 text-decoration-none small">
                    Unsubscribe from Newsletter
                </a>
            </div>
        </div>
    </div>
</footer>

<script>
// Newsletter subscription AJAX
document.getElementById('subscribeForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const messageDiv = document.getElementById('subscribeMessage');
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalBtn = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    fetch('<?php echo SITE_URL; ?>/subscribe.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            messageDiv.innerHTML = '<div class="alert alert-success small py-2">' + data.message + '</div>';
            this.reset();
        } else {
            messageDiv.innerHTML = '<div class="alert alert-danger small py-2">' + data.message + '</div>';
        }
        
        setTimeout(() => {
            messageDiv.innerHTML = '';
        }, 5000);
    })
    .catch(error => {
        messageDiv.innerHTML = '<div class="alert alert-danger small py-2">An error occurred. Please try again.</div>';
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtn;
    });
});
</script>