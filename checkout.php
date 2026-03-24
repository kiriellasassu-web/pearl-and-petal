<?php
include_once 'db/connection.php';

// Initialize cart
if (!isset($_SESSION)) {
    session_start();
}
// require login
if (!isset($_SESSION['user'])) {
    header('Location: login.php?redirect=checkout.php');
    exit();
}
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Get cart items with product details
$cart_items = [];
$total_price = 0;

foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $result = Database::search("SELECT * FROM pearl_and_petal.products WHERE id = ?", "i", [$product_id]);
    if ($product = $result->fetch_assoc()) {
        $product['quantity'] = $quantity;
        $product['total'] = $product['price'] * $quantity;
        $total_price += $product['total'];
        $cart_items[] = $product;
    }
}

$shipping = $total_price > 50 ? 0 : 10;
$tax = $total_price * 0.1;
$final_total = $total_price + $shipping + $tax;

// Handle form submission
$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $zip = trim($_POST['zip']);
    $paypal_id = isset($_POST['paypal_order_id']) ? trim($_POST['paypal_order_id']) : null;
    
    // Validate form
    if (!empty($name) && !empty($email) && !empty($phone) && !empty($address)) {
        // Create order
        $full_address = $address . ', ' . $city . ', ' . $state . ' ' . $zip;
        
        $order_created = Database::iud(
            "INSERT INTO pearl_and_petal.orders (customer_name, customer_email, customer_phone, customer_address, total_amount, status, paypal_id) VALUES (?, ?, ?, ?, ?, ?, ?)",
            "ssssdss",
            [$name, $email, $phone, $full_address, $final_total, 'pending', $paypal_id]
        );
        
        if ($order_created) {
            // Get the inserted order ID
            $order_result = Database::search(
                "SELECT id FROM pearl_and_petal.orders WHERE customer_email = ? ORDER BY created_at DESC LIMIT 1",
                "s",
                [$email]
            );
            $order = $order_result->fetch_assoc();
            $order_id = $order['id'];
            
            // Add order items
            foreach ($cart_items as $item) {
                Database::iud(
                    "INSERT INTO pearl_and_petal.order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)",
                    "iiid",
                    [$order_id, $item['id'], $item['quantity'], $item['price']]
                );
            }
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            $success_msg = 'Order placed successfully! Order ID: #' . str_pad($order_id, 5, '0', STR_PAD_LEFT);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pearl & Petal</title>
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
                        <a class="nav-link" href="index.php#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="cart.php">
                            <i class="fas fa-shopping-cart"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header bg-gradient py-5">
        <div class="container text-center text-white">
            <h1 class="display-4 fw-bold">Checkout</h1>
        </div>
    </section>

    <!-- Checkout Section -->
    <section class="checkout-section py-5">
        <div class="container">
            <?php if ($success_msg): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $success_msg; ?>
                    <a href="index.php" class="ms-2">Return to Home</a>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-5">
                <!-- Checkout Form -->
                <div class="col-lg-8">
                    <form method="POST" class="checkout-form">
                        <!-- Shipping Information -->
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-truck me-2"></i>Shipping Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Full Name *</label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Email *</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Phone *</label>
                                        <input type="tel" name="phone" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Address *</label>
                                        <input type="text" name="address" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">City *</label>
                                        <input type="text" name="city" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">State *</label>
                                        <input type="text" name="state" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">ZIP Code *</label>
                                        <input type="text" name="zip" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Method -->
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-box me-2"></i>Shipping Method</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="shipping" id="standard" value="standard" checked>
                                    <label class="form-check-label" for="standard">
                                        Standard Shipping (5-7 days) <?php echo $total_price > 50 ? '<span class="badge bg-success">FREE</span>' : '- $10.00'; ?>
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="shipping" id="express" value="express">
                                    <label class="form-check-label" for="express">
                                        Express Shipping (2-3 days) - $25.00
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Information -->
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Card Number *</label>
                                        <input type="text" class="form-control" placeholder="1234 5678 9012 3456" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Cardholder Name *</label>
                                        <input type="text" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Expiry Date *</label>
                                        <input type="text" class="form-control" placeholder="MM/YY" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">CVV *</label>
                                        <input type="text" class="form-control" placeholder="123" maxlength="3" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-check me-2"></i>Place Order
                        </button>
                        <!-- hidden field capture PayPal order ID -->
                        <input type="hidden" name="paypal_order_id" id="paypal_order_id" value="">
                    </form>

                    <!-- PayPal Smart Button -->
                    <div class="mt-4 text-center">
                        <div id="paypal-button-container"></div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 fw-bold">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="order-items mb-3" style="max-height: 400px; overflow-y: auto;">
                                <?php foreach ($cart_items as $item): ?>
                                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                        </div>
                                        <span>$<?php echo number_format($item['total'], 2); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <hr>

                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <span>Subtotal</span>
                                    <span>$<?php echo number_format($total_price, 2); ?></span>
                                </div>
                            </div>

                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <span>Shipping</span>
                                    <span><?php echo $shipping == 0 ? '<span class="text-success">FREE</span>' : '$' . number_format($shipping, 2); ?></span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Tax (10%)</span>
                                    <span>$<?php echo number_format($tax, 2); ?></span>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between">
                                <h6 class="fw-bold">Total Amount</h6>
                                <h6 class="fw-bold text-primary">$<?php echo number_format($final_total, 2); ?></h6>
                            </div>

                            <button type="button" class="btn btn-outline-secondary w-100 mt-3">
                                <i class="fas fa-lock me-2"></i>Secure Payment
                            </button>

                            <div class="alert alert-info small mt-3 mb-0">
                                <i class="fas fa-shield-alt me-2"></i>Your payment information is secure and encrypted.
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
                        <li><a href="index.php#about" class="text-decoration-none text-light">About</a></li>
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
    <!-- PayPal SDK (sandbox) -->
    <script src="https://www.paypal.com/sdk/js?client-id=sb&currency=USD"></script>
    <script>
        paypal.Buttons({
            createOrder: function(data, actions) {
                // set up the transaction
                return actions.order.create({
                    purchase_units: [{ amount: { value: '<?php echo number_format($final_total,2); ?>' } }]
                });
            },
            onApprove: function(data, actions) {
                // capture the funds
                return actions.order.capture().then(function(details) {
                    // store the PayPal transaction id and submit the form
                    if (details && details.id) {
                        document.getElementById('paypal_order_id').value = details.id;
                    }
                    document.querySelector('.checkout-form').submit();
                });
            }
        }).render('#paypal-button-container');
    </script>
</body>

</html>
