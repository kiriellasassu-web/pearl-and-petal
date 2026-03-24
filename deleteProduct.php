<?php

session_start();

include('connection/config.php');


if (!isset($_SESSION['admin_logged_in'])) {
    header('location: adminLogin.php');
    exit;
}

if(isset($_GET['id'])){

    $product_id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM `products` WHERE `id`=?");
    $stmt->bind_param('i',$product_id);

    if($stmt->execute()){
        header('location: adminProducts.php?deleted_successfully=Product has been deleted successfully!');
    }else {
        header('location: adminProducts.php?deleted_failure=could not delete the product');
    }

    
}

