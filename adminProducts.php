<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('location: adminLogin.php');
    exit;
}

include('connection/config.php');

// fetch products (could paginate later)
$stmt = $conn->prepare("SELECT * FROM products ORDER BY created_at DESC");
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="assets/images/icon/ico-new.png" />
    <style>
        body {
            background-color: #f7f9fc;
            font-family: 'Poppins', sans-serif;
        }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .card-header { background: linear-gradient(135deg, #007bff, #6610f2); color: white; border-top-left-radius: 15px; border-top-right-radius: 15px; padding: 20px; }
        .table thead { background-color: #343a40; color: white; }
        .table tbody tr:hover { background-color: #f1f1f1; transition: 0.3s; }
        .btn-primary { background: #007bff; border: none; border-radius: 10px; }
        .btn-danger { border-radius: 10px; }
    </style>
</head>
<body>
    <?php include('adminHeader.php'); ?>
    <div class="container-fluid py-4">
        <div class="row">
            <main class="col-12 px-md-4">
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0"><i class="fas fa-box-open"></i> Products</h3>
                        <a href="addProduct.php" class="btn btn-success">+ Add Product</a>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['add_success'])): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['add_success']); ?></div>
                        <?php endif; ?>
                        <?php if (isset($_GET['deleted_successfully'])): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['deleted_successfully']); ?></div>
                        <?php endif; ?>
                        <?php if (isset($_GET['deleted_failure'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['deleted_failure']); ?></div>
                        <?php endif; ?>
                        <?php if (isset($_GET['edit_success_message'])): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['edit_success_message']); ?></div>
                        <?php endif; ?>
                        <?php if (isset($_GET['edit_failure_message'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['edit_failure_message']); ?></div>
                        <?php endif; ?>
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-warning"><?php echo htmlspecialchars($_GET['error']); ?></div>
                        <?php endif; ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover text-center align-middle">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($p = $products->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $p['id']; ?></td>
                                            <td><?php echo htmlspecialchars($p['name']); ?></td>
                                            <td><?php echo htmlspecialchars($p['category']); ?></td>
                                            <td>$<?php echo number_format($p['price'],2); ?></td>
                                            <td><?php echo $p['stock']; ?></td>
                                            <td><?php echo date('Y-m-d', strtotime($p['created_at'])); ?></td>
                                            <td>
                                                <a class="btn btn-sm btn-primary" href="editProduct.php?id=<?php echo $p['id']; ?>"><i class="fas fa-edit"></i></a>
                                                <a class="btn btn-sm btn-danger" href="deleteProduct.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Are you sure?');"><i class="fas fa-trash-alt"></i></a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/451b2ce250.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
