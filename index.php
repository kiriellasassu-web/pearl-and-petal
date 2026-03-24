<?php
include 'header.php';
include 'db/connection.php';
include 'functions.php';

// Get featured products (fresh flowers only)
$Database = new Database();
$result = $Database->search("SELECT * FROM pearl_and_petal.products WHERE category = 'Fresh Flowers' LIMIT 8");

// fetch favorites ids if user logged in
$favorites = [];
if (isset($_SESSION['user'])) {
    $favRes = $Database->search("SELECT product_id FROM pearl_and_petal.favorites WHERE user_id = ?", 'i', [$_SESSION['user']['id']]);
    while ($f = $favRes->fetch_assoc()) {
        $favorites[] = $f['product_id'];
    }
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container-fluid p-0">
        <div class="hero-content">
            <h1 class="mb-3 animate-fade-in">Fresh Flowers</h1>
            <p class="lead mb-4 animate-fade-in">Browse our selection of newly made floral arrangements</p>
            <a href="products.php" class="btn btn-lg btn-primary me-2 animate-fade-in">
                <i class="fas fa-shopping-bag"></i> Shop Now
            </a>
            <a href="about.php" class="btn btn-lg btn-outline-light animate-fade-in">
                <i class="fas fa-info-circle"></i> Learn More
            </a>
        </div>
    </div>
</section>

<!-- Features Section (fresh flower focused) -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="feature-card p-4">
                    <i class="fas fa-seedling feature-icon text-success mb-3"></i>
                    <h5>Always Fresh</h5>
                    <p>Our blooms are delivered fresh from the garden, never wilted.</p>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-card p-4">
                    <i class="fas fa-calendar-alt feature-icon text-primary mb-3"></i>
                    <h5>Seasonal Selection</h5>
                    <p>Discover flowers that are in season for peak beauty and scent.</p>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-card p-4">
                    <i class="fas fa-leaf feature-icon text-warning mb-3"></i>
                    <h5>Eco Packaging</h5>
                    <p>We use sustainable materials to keep your flowers green inside and out.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Fresh Flowers Collection</h2>
        <div class="row">
            <?php
            if ($result && $result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    $isFav = in_array($product['id'], $favorites);
                    ?>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="product-card h-100">
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars(getProductImage($product)); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid">
                                <?php if (isset($_SESSION['user'])): ?>
                                    <button class="btn btn-light btn-sm favorite-btn position-absolute top-0 end-0 m-2" data-product-id="<?php echo $product['id']; ?>" data-action="<?php echo $isFav ? 'remove' : 'add'; ?>">
                                        <i class="<?php echo $isFav ? 'fas' : 'far'; ?> fa-heart text-danger"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                            <div class="product-info p-3">
                                <h6 class="mb-2"><?php echo htmlspecialchars($product['name']); ?></h6>
                                <p class="text-muted small mb-2"><?php echo htmlspecialchars($product['category']); ?></p>
                                <p class="text-truncate"><?php echo htmlspecialchars(substr($product['description'], 0, 50)); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="h6 mb-0 text-primary">$<?php echo number_format($product['price'], 2); ?></span>
                                    <button class="btn btn-sm btn-outline-primary add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>" data-product-name="<?php echo htmlspecialchars($product['name']); ?>" data-product-price="<?php echo $product['price']; ?>">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
        <div class="text-center mt-4">
            <a href="products.php" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- Categories Section (fresh flowers types) -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Browse by Flower Type</h2>
        <div class="row">
            <div class="col-md-2 col-sm-4 mb-3 text-center">
                <div class="category-card">
                    <i class="fas fa-rose"></i>
                    <p class="mt-2"><a href="products.php?category=Roses" class="text-decoration-none">Roses</a></p>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3 text-center">
                <div class="category-card">
                    <i class="fas fa-asterisk"></i>
                    <p class="mt-2"><a href="products.php?category=Tulips" class="text-decoration-none">Tulips</a></p>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3 text-center">
                <div class="category-card">
                    <i class="fas fa-seedling"></i>
                    <p class="mt-2"><a href="products.php?category=Daisies" class="text-decoration-none">Daisies</a></p>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3 text-center">
                <div class="category-card">
                    <i class="fas fa-paw"></i>
                    <p class="mt-2"><a href="products.php?category=Sunflowers" class="text-decoration-none">Sunflowers</a></p>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3 text-center">
                <div class="category-card">
                    <i class="fas fa-star"></i>
                    <p class="mt-2"><a href="products.php?category=Lilies" class="text-decoration-none">Lilies</a></p>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3 text-center">
                <div class="category-card">
                    <i class="fas fa-leaf"></i>
                    <p class="mt-2"><a href="products.php" class="text-decoration-none">All Fresh Flowers</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-light">
    <div class="container text-center">
        <h2 class="mb-3">Need a Fresh Arrangement?</h2>
        <p class="lead mb-4">Our team can craft a custom bouquet just for your occasion.</p>
        <a href="contact.php" class="btn btn-light btn-lg">
            <i class="fas fa-envelope"></i> Order Now
        </a>
    </div>
</section>

<?php include 'footer.php'; ?>
