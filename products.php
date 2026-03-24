<?php
include 'header.php';
include 'db/connection.php';
include 'functions.php';

$Database = new Database();
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Build dynamic query
$query = "SELECT * FROM pearl_and_petal.products WHERE 1=1";
$types = '';
$params = [];

if (!empty($category_filter)) {
    $query .= " AND category = ?";
    $types .= 's';
    $params[] = $category_filter;
}

if (!empty($search_query)) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $types .= 'ss';
    $params[] = '%' . $search_query . '%';
    $params[] = '%' . $search_query . '%';
}

$query .= " ORDER BY created_at DESC";
$result = $Database->search($query, $types ?: null, $params);

// Get all categories
$category_result = $Database->search("SELECT DISTINCT category FROM pearl_and_petal.products");
$categories = [];
if ($category_result) {
    while ($cat = $category_result->fetch_assoc()) {
        $categories[] = $cat['category'];
    }
}

// get favorited product ids for logged-in user
$favorites = [];
if (isset($_SESSION['user'])) {
    $favRes = $Database->search("SELECT product_id FROM pearl_and_petal.favorites WHERE user_id = ?", 'i', [$_SESSION['user']['id']]);
    while ($f = $favRes->fetch_assoc()) {
        $favorites[] = $f['product_id'];
    }
}
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Our Products</h1>
        <p>Discover our beautiful collection of handmade flowers</p>
    </div>
</section>

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Search & Filter</h5>
                        
                        <!-- Search Form -->
                        <form method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search_query); ?>">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>

                        <!-- Category Filter -->
                        <h6 class="mb-3">Categories</h6>
                        <div class="list-group">
                            <a href="products.php" class="list-group-item list-group-item-action <?php echo empty($category_filter) ? 'active' : ''; ?>">
                                All Products
                            </a>
                            <?php
                            foreach ($categories as $cat) {
                                $active = ($category_filter === $cat) ? 'active' : '';
                                echo '<a href="products.php?category=' . urlencode($cat) . '" class="list-group-item list-group-item-action ' . $active . '">' . htmlspecialchars($cat) . '</a>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Results Count -->
                <div class="mb-4">
                    <p class="text-muted">
                        <?php 
                        $count = $result ? $result->num_rows : 0;
                        echo $count . ' product' . ($count !== 1 ? 's' : '') . ' found';
                        ?>
                    </p>
                </div>

                <!-- Products -->
                <div class="row">
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($product = $result->fetch_assoc()) {
                            $isFav = in_array($product['id'], $favorites);
                            ?>
                            <div class="col-md-4 col-sm-6 mb-4">
                                <div class="product-card h-100">
                                    <div class="product-image">
                                        <img src="<?php echo htmlspecialchars(getProductImage($product)); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid">
                                        <div class="product-overlay">
                                            <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i> View Details
                                            </a>
                                            <?php if (isset($_SESSION['user'])): ?>
                                                <button class="btn btn-light btn-sm favorite-btn ms-2" data-product-id="<?php echo $product['id']; ?>" data-action="<?php echo $isFav ? 'remove' : 'add'; ?>">
                                                    <i class="<?php echo $isFav ? 'fas' : 'far'; ?> fa-heart text-danger"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="product-info p-3">
                                        <h6 class="mb-2"><?php echo htmlspecialchars($product['name']); ?></h6>
                                        <p class="text-muted small mb-2"><?php echo htmlspecialchars($product['category']); ?></p>
                                        <p class="text-truncate small"><?php echo htmlspecialchars(substr($product['description'], 0, 40)); ?>...</p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="h6 mb-0 text-primary">$<?php echo number_format($product['price'], 2); ?></span>
                                            <button class="btn btn-sm btn-outline-primary add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>" data-product-name="<?php echo htmlspecialchars($product['name']); ?>" data-product-price="<?php echo $product['price']; ?>">
                                                <i class="fas fa-cart-plus"></i> Add
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<div class="col-12"><div class="alert alert-info">No products found. Try a different search or category.</div></div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
