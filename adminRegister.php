<?php
include('connection/config.php');

if (isset($_POST['register_btn'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('location: adminRegister.php?error=Invalid email format');
        exit;
    }

    // Validate mobile number (Sri Lanka)
    if (!preg_match('/^07[0-9]{8}$/', $mobile)) {
        header('location: adminRegister.php?error=Invalid mobile number');
        exit;
    }

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO `admin` (`fname`, `lname`, `email`, `mobile`, `password`) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sssss', $fname, $lname, $email, $mobile, $password);

    if ($stmt->execute()) {
        header('location: adminLogin.php?register_success=Registration successful! You can now log in.');
    } else {
        header('location: adminRegister.php?error=Something went wrong');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="assets/images/icon/ico-new.png" />

    <style>
        body {
            background-color: #f5f6fa;
            font-family: 'Poppins', sans-serif;
        }

        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            max-width: 450px;
            width: 100%;
        }

        .register-card h2 {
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
            box-shadow: 0 0 0 0.2rem rgba(30,144,255,0.2);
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

        .alert {
            border-radius: 12px;
        }

        .form-text {
            font-size: 0.9rem;
            color: #636e72;
        }

        p.text-center {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-card">
        <h2 class="text-center">Admin Register</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <form id="register-form" action="adminRegister.php" method="POST">
            <div class="mb-3">
                <label for="register-fname" class="form-label">First Name</label>
                <input type="text" class="form-control" id="register-fname" name="fname" placeholder="First Name" required>
            </div>

            <div class="mb-3">
                <label for="register-lname" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="register-lname" name="lname" placeholder="Last Name" required>
            </div>

            <div class="mb-3">
                <label for="register-email" class="form-label">Email</label>
                <input type="email" class="form-control" id="register-email" name="email" placeholder="Email" required>
            </div>

            <div class="mb-3">
                <label for="register-mobile" class="form-label">Mobile</label>
                <input type="text" class="form-control" id="register-mobile" name="mobile" placeholder="Mobile Number" required>
            </div>

            <div class="mb-3">
                <label for="register-password" class="form-label">Password</label>
                <input type="password" class="form-control" id="register-password" name="password" placeholder="Password" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary" name="register_btn">Register</button>
            </div>

            <p class="form-text text-center mt-3">
                Already have an account? <a href="adminLogin.php">Login here</a>
            </p>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/451b2ce250.js" crossorigin="anonymous"></script>
</body>
</html>
