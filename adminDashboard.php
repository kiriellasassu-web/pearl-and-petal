<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: adminLogin.php');
    exit;
}

// Include database configuration
include('connection/config.php');

// Optional: include admin header if you have one
// include('adminHeader.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background-color: #f7f9fc;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card-header {
            background: linear-gradient(135deg, #007bff, #6610f2);
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 20px;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background-color: #343a40;
            color: white;
        }

        .table tbody tr:hover {
            background-color: #f1f1f1;
            transition: 0.3s;
        }

        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 10px;
        }

        .btn-danger {
            border-radius: 10px;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .pagination .page-link {
            border-radius: 8px;
            margin: 0 3px;
        }

        .alert {
            border-radius: 10px;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <?php include('adminHeader.php');
    // Set the current page number
    $page_no = isset($_GET['page_no']) ? intval($_GET['page_no']) : 1;

    // Calculate total records and pages from our orders table
    $stmt1 = $conn->prepare("SELECT COUNT(*) AS total_records FROM orders");
    $stmt1->execute();
    $stmt1->bind_result($total_records);
    $stmt1->fetch();

    $total_records_per_page = 10;
    $offset = ($page_no - 1) * $total_records_per_page;
    $total_no_of_pages = ceil($total_records / $total_records_per_page);

    // Fetch orders fields we use
    $stmt2 = $conn->prepare("SELECT id, customer_name, customer_email, customer_phone, address, total_amount, status, created_at FROM orders ORDER BY created_at DESC LIMIT ?, ?");
    $stmt2->bind_param('ii', $offset, $total_records_per_page);
    $stmt2->execute();
    $orders = $stmt2->get_result();
    ?>

    <div class="container-fluid py-4">
        <div class="row vh-100">

            <!-- optional sidebar could go here -->

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0"><i class="fas fa-box"></i> Orders Dashboard</h3>
                    </div>

                    <div class="card-body">

                        <?php if (isset($_GET['order_updated'])) { ?>
                            <div class="alert alert-success text-center"><?php echo htmlspecialchars($_GET['order_updated']); ?></div>
                        <?php } ?>
                        <?php if (isset($_GET['order_deleted_successfully'])) { ?>
                            <div class="alert alert-success text-center"><?php echo htmlspecialchars($_GET['order_deleted_successfully']); ?></div>
                        <?php } ?>

                        <?php if (isset($_GET['order_failed'])) { ?>
                            <div class="alert alert-danger text-center"><?php echo htmlspecialchars($_GET['order_failed']); ?></div>
                        <?php } ?>
                        <?php if (isset($_GET['order_delete_failure'])) { ?>
                            <div class="alert alert-danger text-center"><?php echo htmlspecialchars($_GET['order_delete_failure']); ?></div>
                        <?php } ?>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover text-center align-middle">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>Total</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order) {  ?>
                                        <tr>
                                            <td><?php echo $order['id']; ?></td>
                                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                            <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $order['status'] == 'pending' ? 'warning' : ($order['status'] == 'completed' ? 'success' : 'secondary'); ?>">
                                                    <?php echo htmlspecialchars($order['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('Y-m-d', strtotime($order['created_at'])); ?></td>
                                            <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                                            <td><?php echo htmlspecialchars($order['address']); ?></td>
                                            <td>$<?php echo number_format($order['total_amount'],2); ?></td>
                                            <td>
                                                <a class="btn btn-sm btn-primary" href="editOrder.php?id=<?php echo $order['id']; ?>"><i class="fas fa-edit"></i></a>
                                                <a class="btn btn-sm btn-danger" href="deleteOrder.php?id=<?php echo $order['id']; ?>" onclick="return confirm('Are you sure?');"><i class="fas fa-trash-alt"></i></a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <nav>
                            <ul class="pagination justify-content-center mt-4">
                                <li class="page-item <?php if ($page_no <= 1) echo 'disabled'; ?>">
                                    <a class="page-link" href="<?php if ($page_no > 1) echo "?page_no=" . ($page_no - 1); ?>">Previous</a>
                                </li>
                                <?php for ($i = 1; $i <= $total_no_of_pages; $i++) { ?>
                                    <li class="page-item <?php if ($page_no == $i) echo 'active'; ?>">
                                        <a class="page-link" href="?page_no=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php } ?>
                                <li class="page-item <?php if ($page_no >= $total_no_of_pages) echo 'disabled'; ?>">
                                    <a class="page-link" href="<?php if ($page_no < $total_no_of_pages) echo "?page_no=" . ($page_no + 1); ?>">Next</a>
                                </li>
                            </ul>
                        </nav>

                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/451b2ce250.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
