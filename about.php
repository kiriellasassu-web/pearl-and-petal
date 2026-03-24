<?php
include_once 'db/connection.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Pearl & Petal</title>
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
                        <a class="nav-link active" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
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
            <h1 class="display-4 fw-bold">About Pearl & Petal</h1>
            <p class="lead">Our Story & Mission</p>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-5 align-items-center mb-5">
                <div class="col-lg-6">
                    <img src="https://via.placeholder.com/500x400?text=Pearl+%26+Petal+Workshop" alt="Pearl & Petal Workshop" class="img-fluid rounded-3 shadow">
                </div>
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4">Our Story</h2>
                    <p class="fs-5 mb-3">Pearl & Petal was founded with a passion for creating beautiful, handmade flowers that bring joy and elegance to every occasion. What started as a small craft hobby has blossomed into a thriving business dedicated to quality and creativity.</p>
                    <p class="fs-5 mb-3">Each flower is meticulously crafted by our team of skilled artisans using premium materials including ribbons, glitter, pipe cleaners, and various other decorative elements. We believe in the power of handmade items to connect people and create lasting memories.</p>
                    <p class="fs-5">Our mission is to provide unique, high-quality handmade flowers that exceed customer expectations and bring a touch of artistry to homes and events worldwide.</p>
                </div>
            </div>

            <!-- Values Section -->
            <div class="row g-4 mb-5">
                <h2 class="text-center mb-4">Our Values</h2>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <i class="fas fa-star fa-3x text-primary mb-3"></i>
                        <h5 class="fw-bold mb-2">Quality</h5>
                        <p class="text-muted">We use only premium materials and techniques to ensure every flower meets our high standards.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                        <h5 class="fw-bold mb-2">Passion</h5>
                        <p class="text-muted">We pour our hearts into every flower we create, ensuring genuine care in every piece.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <i class="fas fa-leaf fa-3x text-success mb-3"></i>
                        <h5 class="fw-bold mb-2">Sustainability</h5>
                        <p class="text-muted">We're committed to eco-friendly practices and sustainable business operations.</p>
                    </div>
                </div>
            </div>

            <!-- Team Section -->
            <div class="row">
                <h2 class="text-center mb-5">Why Choose Us?</h2>
                <div class="col-md-6 mb-4">
                    <div class="d-flex gap-3">
                        <div>
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">100% Handmade</h5>
                            <p class="text-muted mb-0">Each flower is individually crafted with attention to detail</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="d-flex gap-3">
                        <div>
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Premium Materials</h5>
                            <p class="text-muted mb-0">We use only the highest quality materials available</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="d-flex gap-3">
                        <div>
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Fast Shipping</h5>
                            <p class="text-muted mb-0">Your flowers arrive quickly and in perfect condition</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="d-flex gap-3">
                        <div>
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Customer Support</h5>
                            <p class="text-muted mb-0">Our dedicated team is here to help 24/7</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="d-flex gap-3">
                        <div>
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Custom Orders</h5>
                            <p class="text-muted mb-0">We create custom designs tailored to your needs</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="d-flex gap-3">
                        <div>
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Money-Back Guarantee</h5>
                            <p class="text-muted mb-0">30-day guarantee if you're not completely satisfied</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-3">Ready to Experience Pearl & Petal?</h2>
            <p class="lead mb-4">Start browsing our beautiful collection today!</p>
            <div class="d-flex gap-2 justify-content-center">
                <a href="products.php" class="btn btn-light btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Shop Now
                </a>
                <a href="contact.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-envelope me-2"></i>Contact Us
                </a>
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
