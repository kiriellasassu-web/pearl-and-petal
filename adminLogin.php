<?php
session_start();

include('connection/config.php');

if (isset($_SESSION['admin_logged_in'])) {
    header('location: adminDashboard.php');
    exit;
}

if (isset($_POST['login_btn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT `id`, `fname`, `lname`, `email`, `password` FROM `admin` WHERE `email` = ? LIMIT 1");
    $stmt->bind_param('s', $email);

    if ($stmt->execute()) {
        $stmt->bind_result($admin_id, $admin_fname, $admin_lname, $admin_email, $admin_password);
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->fetch();
            
            // Verify password
            if (password_verify($password, $admin_password)) {
                $_SESSION['admin_id'] = $admin_id;
                $_SESSION['admin_fname'] = $admin_fname;
                $_SESSION['admin_lname'] = $admin_lname;
                $_SESSION['admin_email'] = $admin_email;
                $_SESSION['admin_logged_in'] = true;

                header('location: adminDashboard.php?login_success=Logged in successfully!');
            } else {
                header('location: adminLogin.php?error=Incorrect password');
            }
        } else {
            header('location: adminLogin.php?error=Could not verify your account');
        }
    } else {
        header('location: adminLogin.php?error=Something went wrong');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="assets/images/icon/ico-new.png" />

    <style>
        body {
            background-color: #f5f6fa;
            font-family: 'Poppins', sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            max-width: 400px;
            width: 100%;
        }

        .login-card h2 {
            font-weight: 600;
            margin-bottom: 25px;
            color: #2d3436;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
        }

        .form-control:focus {
            border-color: #1e90ff;
            box-shadow: 0 0 0 0.2rem rgba(30, 144, 255, 0.2);
        }

        .btn-primary {
            background-color: #1e90ff;
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            width: 100%;
            transition: 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #187bcd;
        }

        .btn-secondary {
            background-color: #b2bec3;
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s ease;
            color: #2d3436;
        }

        .btn-secondary:hover {
            background-color: #9aa5a8;
            color: #fff;
        }

        .alert {
            border-radius: 12px;
        }

        .form-text {
            font-size: 0.9rem;
            color: #636e72;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <h2 class="text-center">Admin Login</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['register_success'])): ?>
            <div class="alert alert-success text-center"><?= htmlspecialchars($_GET['register_success']); ?></div>
        <?php endif; ?>

        <form id="login-form" action="adminLogin.php" method="POST">
            <div class="mb-3">
                <label for="login-email" class="form-label">Email</label>
                <input type="email" class="form-control" id="login-email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label for="login-password" class="form-label">Password</label>
                <input type="password" class="form-control" id="login-password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="d-grid mb-2">
                <button type="submit" class="btn btn-primary" name="login_btn">Login</button>
            </div>

            <div class="d-grid">
                <a href="adminRegister.php" class="btn btn-secondary">Register</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/451b2ce250.js" crossorigin="anonymous"></script>
</body>
</html>
