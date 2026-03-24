<?php
include('connection/config.php');

if (isset($_GET['id'])) {
    $order_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM `orders` WHERE `id`=?");
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

} else if (isset($_POST['edit_order'])) {

    $order_status = $_POST['status'];
    $order_id = intval($_POST['id']);

    $stmt = $conn->prepare("UPDATE `orders` SET `status`=? WHERE `id`=?");
    $stmt->bind_param('si', $order_status, $order_id);

    if ($stmt->execute()) {
        header('location: adminDashboard.php?order_updated=Order has been updated successfully!');
    } else {
        header('location: adminDashboard.php?order_failed=Error occurred, try again!');
    }
} else {
    header('location: adminDashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Orders</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/images/icon/ico-white.png" />

    <style>
        body {
            background-color: #f7f9fc;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #007bff, #6610f2);
            color: white;
            font-size: 1.4rem;
            font-weight: 600;
            padding: 20px;
            text-align: center;
        }

        label {
            font-weight: 500;
            color: #333;
        }

        p {
            font-size: 1rem;
            color: #555;
            margin-bottom: 0;
        }

        select.form-select {
            border-radius: 10px;
            box-shadow: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #007bff, #6610f2);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #0056b3, #4b0082);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .container {
            max-width: 700px;
        }

        .form-section {
            padding: 40px 30px;
        }

        .back-btn {
            margin-top: 10px;
            display: inline-block;
            color: #007bff;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-btn:hover {
            color: #0056b3;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <?php include('adminHeader.php'); ?>

    <div class="container-fluid py-4">
        <div class="row" style="min-height: 100vh;">

            <main class="col-12 px-md-4">

                <div class="card mt-4">
                    <div class="card-header">
                        <i class="fas fa-edit me-2"></i> Edit Order
                    </div>

                    <div class="card-body form-section">
                        <form id="edit-form" method="POST" action="editOrder.php">

                            <p style="color: red;"><?php if (isset($_GET['error'])) { echo $_GET['error']; } ?></p>

                            <div class="form-group">
                                <label>Order ID</label>
                                <p class="border rounded p-2 bg-light"><?php echo $order['id']; ?></p>
                            </div>

                            <div class="form-group">
                                <label>Order Total</label>
                                <p class="border rounded p-2 bg-light">$<?php echo number_format($order['total_amount'], 2); ?></p>
                            </div>

                            <input type="hidden" name="id" value="<?php echo $order['id']; ?>" />

                            <div class="form-group">
                                <label>Order Status</label>
                                <select class="form-select" required name="status">
                                    <option value="pending" <?php if($order['status']=='pending'){echo "selected";} ?>>Pending</option>
                                    <option value="completed" <?php if($order['status']=='completed'){echo "selected";} ?>>Completed</option>
                                    <option value="cancelled" <?php if($order['status']=='cancelled'){echo "selected";} ?>>Cancelled</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Order Date</label>
                                <p class="border rounded p-2 bg-light"><?php echo $order['created_at']; ?></p>
                            </div>

                            <div class="form-group text-center mt-4">
                                <input type="submit" class="btn btn-primary" name="edit_order" value="Update Order" />
                            </div>

                            <div class="text-center">
                                <a href="adminDashboard.php" class="back-btn"><i class="fas fa-arrow-left me-1"></i> Back to Dashboard</a>
                            </div>

                        </form>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/451b2ce250.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
