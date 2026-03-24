<?php
include('connection/config.php');

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Fetch existing product details
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {
        header("location: adminProducts.php?error=Product not found");
        exit;
    }
} elseif (isset($_POST['edit_btn'])) {
    $product_id = intval($_POST['id']);
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];

    // get existing image
    $stmt_old = $conn->prepare("SELECT image FROM products WHERE id=?");
    $stmt_old->bind_param('i', $product_id);
    $stmt_old->execute();
    $old_image = $stmt_old->get_result()->fetch_assoc()['image'];

    // handle optional new image
    $new_image = $old_image;
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/jpg','image/webp'];
        if (in_array($_FILES['image']['type'], $allowed)) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_image = preg_replace('/\s+/','_', $title) . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], 'assets/images/' . $new_image);
        }
    }

    // Update query
    $stmt = $conn->prepare("UPDATE products 
        SET name=?, category=?, price=?, description=?, stock=?, image=?
        WHERE id=?");

    $stmt->bind_param(
        "ssdsisi",
        $title,
        $category,
        $price,
        $description,
        $stock,
        $new_image,
        $product_id
    );

    if ($stmt->execute()) {
        header("location: adminProducts.php?edit_success_message=Product updated successfully!");
    } else {
        header("location: adminProducts.php?edit_failure_message=Error updating product!");
    }
    exit;
} else {
    header('location: adminProducts.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="assets/images/icon/ico-new.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f3f6ff, #eef2f9);
            font-family: "Poppins", sans-serif;
            color: #2d3436;
        }
        .page-title {
            font-weight: 700;
            font-size: 1.8rem;
            color: #222;
        }
        .card {
            border: none;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(0,0,0,0.07);
            padding: 30px;
        }
        .form-control, .form-select {
            border-radius: 14px;
            padding: 12px 16px;
            border: 1px solid #dcdfe3;
            transition: 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0,123,255,0.15);
        }
        label {
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
        }
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0056d2);
            border: none;
            padding: 12px 26px;
            font-weight: 600;
            border-radius: 14px;
            transition: 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,123,255,0.3);
        }
        .image-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 12px;
        }
        .image-preview img {
            width: 90px;
            height: 90px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid #f0f2f5;
            transition: 0.3s;
        }
        .image-preview img:hover {
            transform: scale(1.05);
            border-color: #007bff;
        }
        .file-input label {
            font-weight: 500;
            color: #555;
        }
        .section-divider {
            border-bottom: 2px solid #e9ecef;
            margin: 20px 0;
        }
        @media (max-width: 768px) {
            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <?php include('adminHeader.php'); ?>
    <div class="container-fluid">
        <div class="row">

            <main class="col-12 px-md-4 py-4">
                <h2 class="page-title mb-4"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit Product</h2>

                <div class="card">
                    <form id="edit-form" method="POST" action="editProduct.php" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>" />

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Product Name</label>
                                <input type="text" class="form-control" name="title" 
                                       value="<?php echo htmlspecialchars($product['name']); ?>" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Description</label>
                                <textarea class="form-control" name="description" rows="3" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Price ($)</label>
                                <input type="number" step="0.01" class="form-control" name="price" 
                                       value="<?php echo htmlspecialchars($product['price']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Stock</label>
                                <input type="number" class="form-control" name="stock" 
                                       value="<?php echo htmlspecialchars($product['stock']); ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Category</label>
                                <select class="form-select" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php
                                    $cats = ['Ribbon Flowers','Glitter Flowers','Pipe Cleaners','Rose Flowers','Custom Designs'];
                                    foreach ($cats as $cat) {
                                        $sel = ($product['category'] === $cat) ? 'selected' : '';
                                        echo "<option value=\"{$cat}\" {$sel}>{$cat}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Current Image</label>
                                <?php if (!empty($product['image'])): ?>
                                    <div class="image-preview">
                                        <img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="Image">
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted">No image available</p>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mt-3 file-input">
                                <label>Change Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                            </div>

                            <div class="col-12 text-end mt-4">
                                <button type="submit" class="btn btn-primary" name="edit_btn">
                                    <i class="fa-solid fa-floppy-disk me-2"></i>Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>

