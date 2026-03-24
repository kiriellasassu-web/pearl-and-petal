<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('location: adminLogin.php');
    exit;
}

include('connection/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_btn'])) {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $description = trim($_POST['description']);

    if (!$name || !$category || !$price || !$description) {
        header('Location: addProduct.php?error=Please fill all required fields');
        exit;
    }

    $image_name = null;
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/jpg','image/webp'];
        if (in_array($_FILES['image']['type'], $allowed)) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = preg_replace('/\s+/', '_', $name) . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], 'assets/images/' . $image_name);
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, category, price, description, stock, image) VALUES (?,?,?,?,?,?)");
    // s = name, s = category, d = price, s = description, i = stock, s = image
    $stmt->bind_param('ssdsis', $name, $category, $price, $description, $stock, $image_name);

    if ($stmt->execute()) {
        header('Location: adminProducts.php?add_success=Product added successfully');
    } else {
        header('Location: addProduct.php?error=Failed to add product');
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="assets/images/icon/ico-new.png" />
    <style>
        body { background-color: #f7f9fc; font-family: 'Poppins', sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .form-control, .form-select { border-radius: 10px; }
    </style>
</head>
<body>
    <?php include('adminHeader.php'); ?>
    <div class="container-fluid py-4">
        <div class="row">
            <main class="col-12 px-md-4">
                <div class="card mt-4 p-4">
                    <h3 class="mb-4">Add New Product</h3>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="addProduct.php" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php
                                    $cats = ['Ribbon Flowers','Glitter Flowers','Pipe Cleaners','Rose Flowers','Custom Designs'];
                                    foreach ($cats as $cat) {
                                        echo "<option value=\"$cat\">$cat</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Price ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Stock</label>
                                <input type="number" name="stock" class="form-control" value="0" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>

                            <div class="col-12 text-end mt-4">
                                <button type="submit" name="add_btn" class="btn btn-success">Add Product</button>
                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
