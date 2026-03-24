<?php
include_once 'db/connection.php';
session_start();

$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (!empty($name) && !empty($email) && !empty($message)) {
        // In a real scenario, you'd save this to a database or send an email
        // For now, we'll just show a success message
        $success_msg = "Thank you for your message! We'll get back to you soon.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Pearl & Petal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-flower"></i> Pearl & Petal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="cart.php">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if (!empty($_SESSION['cart'])): ?>
                                <span class="cart-badge"><?php echo count($_SESSION['cart']); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header bg-gradient py-5">
        <div class="container text-center text-white">
            <h1 class="display-4 fw-bold">Contact Us</h1>
            <p class="lead">We'd love to hear from you!</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5">
        <div class="container">
            <?php if ($success_msg): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $success_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-5 mb-5">
                <!-- Contact Info -->
                <div class="col-lg-4">
                    <div class="contact-info">
                        <h4 class="fw-bold mb-4">Get in Touch</h4>

                        <div class="mb-4">
                            <div class="d-flex gap-3 mb-3">
                                <i class="fas fa-map-marker-alt text-primary fs-5"></i>
                                <div>
                                    <h6 class="fw-bold">Address</h6>
                                    <p class="text-muted">123 Flower Street<br>Garden City, NY 10001<br>United States</p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex gap-3 mb-3">
                                <i class="fas fa-phone text-primary fs-5"></i>
                                <div>
                                    <h6 class="fw-bold">Phone</h6>
                                    <p class="text-muted">+1 (555) 123-4567<br><small>Mon-Fri, 9AM-5PM EST</small></p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex gap-3 mb-3">
                                <i class="fas fa-envelope text-primary fs-5"></i>
                                <div>
                                    <h6 class="fw-bold">Email</h6>
                                    <p class="text-muted">info@pearlandpetal.com<br>support@pearlandpetal.com</p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex gap-3 mb-3">
                                <i class="fas fa-clock text-primary fs-5"></i>
                                <div>
                                    <h6 class="fw-bold">Business Hours</h6>
                                    <p class="text-muted">Monday - Friday: 9:00 AM - 5:00 PM<br>Saturday: 10:00 AM - 3:00 PM<br>Sunday: Closed</p>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3">Follow Us</h6>
                        <div class="social-links">
                            <a href="#" class="btn btn-primary btn-sm me-2"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="btn btn-info btn-sm me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-danger btn-sm me-2"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="btn btn-danger btn-sm"><i class="fab fa-pinterest"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-5">
                            <h4 class="fw-bold mb-4">Send us a Message</h4>

                            <form method="POST">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Name *</label>
                                        <input type="text" name="name" class="form-control form-control-lg" 
                                               placeholder="Your name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Email *</label>
                                        <input type="email" name="email" class="form-control form-control-lg" 
                                               placeholder="your@email.com" required>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Phone</label>
                                        <input type="tel" name="phone" class="form-control form-control-lg" 
                                               placeholder="(555) 123-4567">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Subject *</label>
                                        <input type="text" name="subject" class="form-control form-control-lg" 
                                               placeholder="How can we help?" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Message *</label>
                                    <textarea name="message" class="form-control" rows="6" 
                                              placeholder="Your message here..." required></textarea>
                                </div>

                                <button type="submit" name="send_message" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="row mt-5 pt-5 border-top">
                <h3 class="fw-bold mb-4 text-center">Frequently Asked Questions</h3>

                <div class="col-lg-8 mx-auto">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#faq1">
                                    How long does shipping take?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Standard shipping takes 5-7 business days. Express shipping (2-3 days) is also available for an additional fee.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#faq2">
                                    Do you offer custom orders?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes! We love creating custom flower arrangements. Please contact us with your specific requirements.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#faq3">
                                    What's your return policy?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We offer a 30-day money-back guarantee. If you're not satisfied with your purchase, contact us for a full refund.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#faq4">
                                    Are your flowers waterproof?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Most of our flowers are not waterproof but are water-resistant. We recommend keeping them away from excessive moisture. Some specific designs can be made water-resistant upon request.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#faq5">
                                    Do you ship internationally?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we ship to selected countries worldwide. Shipping costs and times vary. Contact us for international shipping details.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="footer bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <h5 class="fw-bold mb-3">Pearl & Petal</h5>
                    <p>Creating beautiful handmade flowers for every occasion.</p>
                </div>
                <div class="col-md-3">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-decoration-none text-light">Home</a></li>
                        <li><a href="products.php" class="text-decoration-none text-light">Shop</a></li>
                        <li><a href="about.php" class="text-decoration-none text-light">About</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5 class="fw-bold mb-3">Products</h5>
                    <ul class="list-unstyled">
                        <li><a href="products.php?category=Ribbon+Flowers" class="text-decoration-none text-light">Ribbon Flowers</a></li>
                        <li><a href="products.php?category=Glitter+Flowers" class="text-decoration-none text-light">Glitter Flowers</a></li>
                        <li><a href="products.php?category=Pine+Cleaner+Flowers" class="text-decoration-none text-light">Pipe Cleaners</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5 class="fw-bold mb-3">Follow Us</h5>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center pt-3">
                <p class="mb-0">&copy; 2024 Pearl & Petal. All rights reserved. | Handmade with <i class="fas fa-heart text-danger"></i></p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>
