<?php
include_once 'db/connection.php';
session_start();
include 'functions.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php?redirect=favorites.php');
    exit();
}

$user_id = $_SESSION['user']['id'];

// fetch favorite products
$result = Database::search(
    "SELECT p.* FROM products p JOIN favorites f ON p.id = f.product_id WHERE f.user_id = ?",
    'i',
    [$user_id]
);
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Favorites - Pearl & Petal</title>
    <link rel="icon" href="assets/iconn.png" type="image/png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Your Favorites</h2>
            <?php if (empty($products)): ?>
                <div class="alert alert-info">You haven&rsquo;t favorited any products yet.</div>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-4">
                            <div class="product-card h-100">
                                <div class="product-image">
                                    <img src="<?php echo htmlspecialchars(getProductImage($product)); ?>" class="img-fluid">
                                    <div class="product-overlay">
                                        <button class="btn btn-light btn-sm favorite-btn" data-product-id="<?php echo $product['id']; ?>" data-action="remove">
                                            <i class="fas fa-heart text-danger"></i>
                                        </button>
                                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm ms-2">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="product-body p-3">
                                    <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <span class="product-price text-primary">$<?php echo number_format($product['price'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.favorite-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const pid = this.dataset.productId;
                const act = this.dataset.action;
                fetch('favorite.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `product_id=${pid}&action=${act}`
                }).then(r=>r.json()).then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            });
        });
    </script>
</body>
</html>