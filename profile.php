<?php
include_once 'db/connection.php';
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php?redirect=profile.php');
    exit();
}

$uid = $_SESSION['user']['id'];

// fetch orders for user
$orderRes = Database::search("SELECT * FROM orders WHERE customer_email = ? ORDER BY created_at DESC", 's', [$_SESSION['user']['email']]);
$orders = [];
while ($o = $orderRes->fetch_assoc()) {
    $orders[] = $o;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile - Pearl & Petal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">My Profile</h2>
            <?php
            // profile update / password handling
            $messages = [];
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (isset($_POST['update_profile'])) {
                    $newName = trim($_POST['name']);
                    $newEmail = trim($_POST['email']);
                    if ($newName && filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                        Database::iud("UPDATE users SET name = ?, email = ? WHERE id = ?", 'ssi', [$newName, $newEmail, $uid]);
                        $_SESSION['user']['name'] = $newName;
                        $_SESSION['user']['email'] = $newEmail;
                        $messages[] = ['type'=>'success','text'=>'Profile updated.'];
                    } else {
                        $messages[] = ['type'=>'warning','text'=>'Please enter valid name and email.'];
                    }
                }
                if (isset($_POST['change_password'])) {
                    $current = $_POST['current_password'];
                    $new = $_POST['new_password'];
                    $confirm = $_POST['confirm_password'];
                    $userRow = Database::search("SELECT password FROM users WHERE id = ?", 'i', [$uid])->fetch_assoc();
                    if (password_verify($current, $userRow['password'])) {
                        if ($new === $confirm && strlen($new) >= 6) {
                            $hash = password_hash($new, PASSWORD_BCRYPT);
                            Database::iud("UPDATE users SET password = ? WHERE id = ?", 'si', [$hash, $uid]);
                            $messages[] = ['type'=>'success','text'=>'Password changed successfully.'];
                        } else {
                            $messages[] = ['type'=>'warning','text'=>'New passwords must match and be at least 6 characters.'];
                        }
                    } else {
                        $messages[] = ['type'=>'danger','text'=>'Current password is incorrect.'];
                    }
                }
            }
            ?>
            <?php foreach ($messages as $m): ?>
                <div class="alert alert-<?php echo $m['type']; ?>"><?php echo htmlspecialchars($m['text']); ?></div>
            <?php endforeach; ?>

            <!-- profile edit form -->
            <div class="card mb-5">
                <div class="card-body">
                    <h5 class="card-title">Edit Profile</h5>
                    <form method="POST" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($_SESSION['user']['name']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_SESSION['user']['email']); ?>">
                        </div>
                        <div class="col-12">
                            <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- password change form -->
            <div class="card mb-5">
                <div class="card-body">
                    <h5 class="card-title">Change Password</h5>
                    <form method="POST" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="change_password" class="btn btn-secondary">Change Password</button>
                        </div>
                    </form>
                </div>
            </div>

            <h3 class="mb-3">Order History</h3>
            <?php if (empty($orders)): ?>
                <p>You haven't placed any orders yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Payment Ref</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $ord): ?>
                                <tr>
                                    <td>#<?php echo str_pad($ord['id'],5,'0',STR_PAD_LEFT); ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($ord['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($ord['status']); ?></td>
                                    <td>$<?php echo number_format($ord['total_amount'],2); ?></td>
                                    <td><?php echo htmlspecialchars($ord['paypal_id'] ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>