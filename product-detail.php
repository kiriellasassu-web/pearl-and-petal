<?php
include 'header.php';
include 'db/connection.php';
include 'functions.php';

$Database = new Database();
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header("Location: products.php");
    exit;
}

$result = $Database->search("SELECT * FROM pearl_and_petal.products WHERE id = ?", 'i', [$product_id]);
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: products.php");
    exit;
}

// Get related products (same category)
$related_result = $Database->search(
    "SELECT * FROM pearl_and_petal.products WHERE category = ? AND id != ? LIMIT 4",
    'si',
    [$product['category'], $product_id]
);

// favorite status
$isFavProduct = false;
$favRelatedIds = [];
if (isset($_SESSION['user'])) {
    $uid = $_SESSION['user']['id'];
    $check = $Database->search("SELECT id FROM pearl_and_petal.favorites WHERE user_id = ? AND product_id = ?", 'ii', [$uid, $product_id]);
    if ($check && $check->num_rows > 0) {
        $isFavProduct = true;
    }
    // fetch related favorites ids
    $relatedFavRes = $Database->search("SELECT product_id FROM pearl_and_petal.favorites WHERE user_id = ?", 'i', [$uid]);
    while ($r = $relatedFavRes->fetch_assoc()) {
        $favRelatedIds[] = $r['product_id'];
    }
}
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="py-3">
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">Products</a></li>
            <li class="breadcrumb-item"><a href="products.php?category=<?php echo urlencode($product['category']); ?>"><?php echo htmlspecialchars($product['category']); ?></a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </div>
</nav>

<!-- Product Detail -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-6 mb-4">
                <div class="product-detail-image">
                    <img src="<?php echo htmlspecialchars(getProductImage($product)); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid">
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-6">
                <span class="badge bg-info mb-3"><?php echo htmlspecialchars($product['category']); ?></span>
                <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <!-- Rating -->
                <div class="mb-3">
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star-half-alt text-warning"></i>
                    <span class="ms-2 text-muted">(24 reviews)</span>
                </div>

                <!-- Price -->
                <h3 class="text-primary mb-3">$<?php echo number_format($product['price'], 2); ?></h3>

                <!-- Description -->
                <p class="mb-4"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

                <!-- Stock Status -->
                <div class="mb-4">
                    <?php
                    if ($product['stock'] > 0) {
                        echo '<span class="badge bg-success">In Stock (' . $product['stock'] . ' available)</span>';
                    } else {
                        echo '<span class="badge bg-danger">Out of Stock</span>';
                    }
                    ?>
                </div>

                <!-- Quantity & Add to Cart -->
                <div class="mb-4">
                    <label for="quantity" class="form-label">Quantity:</label>
                    <div class="input-group mb-4" style="width: 150px;">
                        <button class="btn btn-outline-secondary" type="button" id="decrease-qty">-</button>
                        <input type="number" class="form-control text-center" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                        <button class="btn btn-outline-secondary" type="button" id="increase-qty">+</button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mb-4">
                    <button class="btn btn-primary btn-lg me-2 add-to-cart-btn" 
                            data-product-id="<?php echo $product['id']; ?>" 
                            data-product-name="<?php echo htmlspecialchars($product['name']); ?>" 
                            data-product-price="<?php echo $product['price']; ?>"
                            id="cart-button"
                            <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <?php if (isset($_SESSION['user'])): ?>
                        <button class="btn btn-outline-primary btn-lg favorite-btn" data-product-id="<?php echo $product['id']; ?>" data-action="<?php echo $isFavProduct ? 'remove' : 'add'; ?>">
                            <i class="<?php echo $isFavProduct ? 'fas' : 'far'; ?> fa-heart"></i> <?php echo $isFavProduct ? 'Remove Favorite' : 'Add to Favorites'; ?>
                        </button>
                    <?php else: ?>
                        <a href="login.php?redirect=product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-lg">
                            <i class="far fa-heart"></i> Login to Save
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Additional Info -->
                <div class="row mt-5 pt-5 border-top">
                    <div class="col-md-6">
                        <h6>Shipping Info</h6>
                        <p class="text-muted small">
                            <i class="fas fa-truck"></i> Free shipping on orders over $50<br>
                            <i class="fas fa-clock"></i> Delivery in 3-5 business days
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>Return Policy</h6>
                        <p class="text-muted small">
                            <i class="fas fa-redo"></i> 30-day money-back guarantee<br>
                            <i class="fas fa-check"></i> Handmade with quality materials
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if ($related_result && $related_result->num_rows > 0): ?>
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-4">Related Products</h2>
        <div class="row">
            <?php
            while ($related = $related_result->fetch_assoc()) {
                $isRelFav = in_array($related['id'], $favRelatedIds);
                ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="product-card h-100">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars(getProductImage($related)); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>" class="img-fluid">
                            <?php if (isset($_SESSION['user'])): ?>
                                <button class="btn btn-light btn-sm favorite-btn position-absolute top-0 end-0 m-2" data-product-id="<?php echo $related['id']; ?>" data-action="<?php echo $isRelFav ? 'remove' : 'add'; ?>">
                                    <i class="<?php echo $isRelFav ? 'fas' : 'far'; ?> fa-heart text-danger"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="product-info p-3">
                            <h6 class="mb-2"><?php echo htmlspecialchars($related['name']); ?></h6>
                            <p class="text-muted small"><?php echo htmlspecialchars($related['category']); ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="h6 mb-0 text-primary">$<?php echo number_format($related['price'], 2); ?></span>
                                <a href="product-detail.php?id=<?php echo $related['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const decreaseBtn = document.getElementById('decrease-qty');
    const increaseBtn = document.getElementById('increase-qty');
    const quantityInput = document.getElementById('quantity');
    const cartBtn = document.getElementById('cart-button');

    decreaseBtn.addEventListener('click', function() {
        if (quantityInput.value > 1) {
            quantityInput.value = parseInt(quantityInput.value) - 1;
        }
    });

    increaseBtn.addEventListener('click', function() {
        if (parseInt(quantityInput.value) < parseInt(quantityInput.max)) {
            quantityInput.value = parseInt(quantityInput.value) + 1;
        }
    });

    cartBtn.addEventListener('click', function() {
        const quantity = parseInt(quantityInput.value);
        const originalFunction = cartBtn.onclick;
        
        for (let i = 1; i < quantity; i++) {
            // Trigger additional clicks
            const btn = document.querySelector('[data-product-id="<?php echo $product['id']; ?>"]');
            if (btn && btn !== cartBtn) btn.click();
        }
    });
});
</script>

<?php include 'footer.php'; ?>
