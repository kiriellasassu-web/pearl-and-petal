<?php
include 'header.php';
include 'db/connection.php';

$Database = new Database();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Shopping Cart</h1>
        <p>Review and manage your items</p>
    </div>
</section>

<!-- Cart Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <?php if (empty($cart)): ?>
                <!-- Empty Cart -->
                <div class="col-md-8 mx-auto">
                    <div class="alert alert-info text-center p-5">
                        <i class="fas fa-shopping-cart fs-1 mb-3"></i>
                        <h5>Your cart is empty</h5>
                        <p class="mb-3">Add some beautiful handmade flowers to get started!</p>
                        <a href="products.php" class="btn btn-primary">Continue Shopping</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($cart as $item) {
                                    $item_total = $item['price'] * $item['quantity'];
                                    $total += $item_total;
                                    echo '
                                    <tr class="cart-item" data-item-key="' . htmlspecialchars($item['id']) . '">
                                        <td>
                                            <strong>' . htmlspecialchars($item['name']) . '</strong>
                                        </td>
                                        <td>$' . number_format($item['price'], 2) . '</td>
                                        <td>
                                            <div class="input-group" style="width: 100px;">
                                                <button class="btn btn-outline-secondary btn-sm qty-decrease">-</button>
                                                <input type="number" class="form-control form-control-sm text-center qty-input" value="' . $item['quantity'] . '" min="1">
                                                <button class="btn btn-outline-secondary btn-sm qty-increase">+</button>
                                            </div>
                                        </td>
                                        <td>$' . number_format($item_total, 2) . '</td>
                                        <td>
                                            <button class="btn btn-sm btn-danger remove-item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    ';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Order Summary</h5>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>$<span id="subtotal"><?php echo number_format($total, 2); ?></span></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span id="shipping-cost">Free</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Tax (10%):</span>
                                <span>$<span id="tax"><?php echo number_format($total * 0.1, 2); ?></span></span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-4">
                                <h6>Total:</h6>
                                <h6>$<span id="total-price"><?php echo number_format($total * 1.1, 2); ?></span></h6>
                            </div>

                            <a href="checkout.php" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-credit-card"></i> Proceed to Checkout
                            </a>
                            <a href="products.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
                        </div>
                    </div>

                    <!-- Free Shipping Info -->
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-truck"></i> Free shipping on orders over $50!
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
