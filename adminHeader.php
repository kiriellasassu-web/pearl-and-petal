<?php
include('connection/config.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// reusable admin navigation bar (to be included after <body> tag)
?>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="adminDashboard.php">
      <img src="assets/images/icon/icon-1.png" alt="Logo" style="height:40px;">
      <span class="ms-3 font">Pearl &amp; Petal Admin</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <?php if (isset($_SESSION['admin_logged_in'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="adminDashboard.php">Orders</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="adminProducts.php">Products</a>
          </li>
          <li class="nav-item">
            <a href="adminLogout.php" class="nav-link btn btn-outline-dark">Logout</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<style>
    .navbar {
      background-color: #1e90ff;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .navbar-brand {
      font-weight: 600;
      color: #fff !important;
      display: flex;
      align-items: center;
    }

    .navbar-brand .font {
      font-size: 1.4rem;
      color: #fff;
    }

    .nav-link {
      color: #fff !important;
    }

    .nav-link.btn-outline-dark {
      color: #fff;
      border-color: #fff;
    }

    .nav-link.btn-outline-dark:hover {
      background-color: #fff;
      color: #1e90ff;
    }

    @media (max-width: 991px) {
      .navbar-collapse {
        background-color: #1e90ff;
        padding: 15px;
        border-radius: 10px;
      }
      .nav-link.btn-outline-dark {
        display: block;
        margin-top: 10px;
        text-align: center;
      }
    }
</style>
