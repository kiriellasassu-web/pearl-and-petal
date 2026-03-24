<?php
include_once 'db/connection.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$user_id = $_SESSION['user']['id'];
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

if ($action === 'add') {
    // check exists
    $check = Database::search("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?", 'ii', [$user_id, $product_id]);
    if ($check && $check->num_rows === 0) {
        Database::iud("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)", 'ii', [$user_id, $product_id]);
    }
    echo json_encode(['success' => true, 'favorited' => true]);
} elseif ($action === 'remove') {
    Database::iud("DELETE FROM favorites WHERE user_id = ? AND product_id = ?", 'ii', [$user_id, $product_id]);
    echo json_encode(['success' => true, 'favorited' => false]);
} else {
    echo json_encode(['success' => false, 'message' => 'Unknown action']);
}
