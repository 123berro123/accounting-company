<?php
require_once 'config/config.php';
$pageTitle = 'Contact Us - ' . getSetting('site_name_en');

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = clean($_POST['name']);
    $email = clean($_POST['email']);
    $phone = clean($_POST['phone']);
    $subject = clean($_POST['subject']);
    $message = clean($_POST['message']);
    
    $errors = [];
    
    if(empty($name)) $errors[] = "Name is required";
    if(empty($email)) $errors[] = "Email is required";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if(empty($message)) $errors[] = "Message is required";
    
    if(empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) 
                              VALUES (?, ?, ?, ?, ?)");
        
        if($stmt->execute([$name, $email, $phone, $subject, $message])) {
            setMessage("Thank you! Your message has been sent successfully. We will contact you soon.", 'success');
            redirect('/contact.php');
        } else {
            setMessage("An error occurred. Please try again.", 'error');
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Contact Us</h1>
        <p class="lead">Get in touch with us for any inquiries</p>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section py-5">
    <div class="container">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Send Us a Message</h3>
                        
                        <?php 
                        showMessage();
                        
                        if(isset($errors) && !empty($errors)): 
                        ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" 
                                           value="<?php echo $_POST['name'] ?? ''; ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?php echo $_POST['email'] ?? ''; ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control" 
                                           value="<?php echo $_POST['phone'] ?? ''; ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Subject</label>
                                    <input type="text" name="subject" class="form-control" 
                                           value="<?php echo $_POST['subject'] ?? ''; ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Message *</label>
                                <textarea name="message" class="form-control" rows="6" required><?php echo $_POST['message'] ?? ''; ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Info -->
            <!-- Contact Info -->
<div class="col-lg-4">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-4">
                <i class="fas fa-info-circle text-primary"></i> Contact Information
            </h5>
            
            <div class="mb-4">
                <h6 class="fw-bold">
                    <i class="fas fa-map-marker-alt text-primary"></i> Address
                </h6>
                <p class="text-muted"><?php echo getSetting('company_address_en'); ?></p>
            </div>
            
            <div class="mb-4">
                <h6 class="fw-bold">
                    <i class="fas fa-phone text-primary"></i> Phone
                </h6>
                <p class="text-muted mb-2">
                    <a href="tel:+961817130" class="text-decoration-none">
                        +961 81 713 0
                    </a>
                </p>
                <a href="tel:+961817130" class="btn btn-outline-primary btn-sm w-100 mb-2">
                    <i class="fas fa-phone me-2"></i>Call Now
                </a>
            </div>
            
            <div class="mb-4">
                <h6 class="fw-bold">
                    <i class="fab fa-whatsapp text-success"></i> WhatsApp
                </h6>
                <p class="text-muted mb-2">+961 81 713 0</p>
                <a href="https://wa.me/961817130?text=Hello%20ClearBooks,%20I%20would%20like%20to%20inquire%20about%20your%20services" 
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-success btn-sm w-100 mb-2">
                    <i class="fab fa-whatsapp me-2"></i>Chat on WhatsApp
                </a>
            </div>
            
            <div class="mb-4">
                <h6 class="fw-bold">
                    <i class="fas fa-envelope text-primary"></i> Email
                </h6>
                <p class="text-muted mb-2">
                    <a href="mailto:<?php echo getSetting('company_email'); ?>" class="text-decoration-none">
                        <?php echo getSetting('company_email'); ?>
                    </a>
                </p>
                <a href="mailto:<?php echo getSetting('company_email'); ?>" class="btn btn-outline-primary btn-sm w-100">
                    <i class="fas fa-envelope me-2"></i>Send Email
                </a>
            </div>
        </div>
    </div>
    
    <div class="card shadow-sm bg-primary text-white">
        <div class="card-body text-center">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-clock me-2"></i>Business Hours
            </h5>
            <p class="mb-2">Monday - Friday</p>
            <p class="mb-2">9:00 AM - 5:00 PM</p>
            <hr class="bg-white">
            <p class="mb-0 small">Saturday & Sunday: Closed</p>
        </div>
    </div>
</div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>