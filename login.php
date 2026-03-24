<?php
include_once 'db/connection.php';
session_start();

$errors = [];
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = 'Both fields are required.';
    }
    if (empty($errors)) {
        $result = Database::search("SELECT * FROM users WHERE email = ?", 's', [$email]);
        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // remove password
                    unset($user['password']);
                $_SESSION['user'] = $user;

                // if redirected from add-to-cart action, perform cart addition now
                if (isset($_GET['add_to_cart'])) {
                    $pid = intval($_GET['add_to_cart']);
                    $qty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;
                    if ($pid > 0 && $qty > 0) {
                        if (!isset($_SESSION['cart'])) {
                            $_SESSION['cart'] = [];
                        }
                        if (isset($_SESSION['cart'][$pid])) {
                            $_SESSION['cart'][$pid]['quantity'] += $qty;
                        } else {
                            $db = new Database();
                            $pres = $db->search("SELECT id, name, price FROM products WHERE id = ?", 'i', [$pid]);
                            if ($pres && $pres->num_rows > 0) {
                                $prod = $pres->fetch_assoc();
                                $_SESSION['cart'][$pid] = [
                                    'id' => $prod['id'],
                                    'name' => $prod['name'],
                                    'price' => $prod['price'],
                                    'quantity' => $qty
                                ];
                                $_SESSION['cart_message'] = "Added {$qty} x {$prod['name']} to cart.";
                            }
                        }
                    }
                }

                header("Location: $redirect");
                exit;
            } else {
                $errors[] = 'Invalid credentials.';
            }
        } else {
            $errors[] = 'Invalid credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pearl & Petal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Member Login</h2>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="POST" class="mx-auto" style="max-width:400px;">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="<?php echo isset($email)?htmlspecialchars($email):''; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <p class="text-center mt-3">Don't have an account? <a href="signup.php?redirect=<?php echo urlencode($redirect); ?>">Sign up here</a>.</p>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>