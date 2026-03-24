<?php
session_start();

// handle add-to-cart form submissions globally
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    require_once 'db/connection.php';
    $pid = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    if ($pid > 0 && $qty > 0) {
        // fetch product info
        $db = new Database();
        $res = $db->search("SELECT id,name,price FROM pearl_and_petal.products WHERE id = ?", 'i', [$pid]);
        if ($res && $res->num_rows > 0) {
            $prod = $res->fetch_assoc();
            // initialize cart
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            // if already exists add quantity
            if (isset($_SESSION['cart'][$pid])) {
                $_SESSION['cart'][$pid]['quantity'] += $qty;
            } else {
                $_SESSION['cart'][$pid] = [
                    'id'=> $prod['id'],
                    'name'=> $prod['name'],
                    'price'=> $prod['price'],
                    'quantity'=> $qty
                ];
            }
            // flash message for notification via session
            $_SESSION['cart_message'] = "Added {$qty} x {$prod['name']} to cart.";
        }
    }
    // redirect to avoid form resubmission
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pearl & Petal - Handmade Flowers</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <img src="assets/iconn.png" alt="Logo" style="height:24px; width:24px; margin-right:8px;">
                <span><i class="fas fa-flower"></i> Pearl & Petal</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">
                            <i class="fas fa-leaf"></i> Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">
                            <i class="fas fa-info-circle"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">
                            <i class="fas fa-envelope"></i> Contact
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user']['name']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="favorites.php">Favorites</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> Account
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                                <li><a class="dropdown-item" href="login.php">Login</a></li>
                                <li><a class="dropdown-item" href="signup.php">Sign Up</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link cart-link" href="cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart 
                            <span class="badge bg-danger" id="cart-count">
                                <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<script>var isLoggedIn = <?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>;</script>
<?php if (isset($_SESSION['cart_message'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // use showNotification defined in script.js
        if (typeof showNotification === 'function') {
            showNotification(<?php echo json_encode($_SESSION['cart_message']); ?>, 'success');
        }
    });
</script>
<?php unset($_SESSION['cart_message']); endif; ?>
