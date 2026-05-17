<?php
session_start();
require_once('../class/client.class.php');
header('Content-Type: application/json');

$response = array('status' => 'error', 'message' => 'Invalid request');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(array('status' => 'error', 'message' => 'Please login first'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['pro_id'])) {
    echo json_encode($response);
    exit;
}

$productId = (int)$_POST['pro_id'];
$client = new clientData();
$product = $client->selectProductById($productId);

if (!$product) {
    echo json_encode(array('status' => 'error', 'message' => 'Product not found'));
    exit;
}

$name = isset($product['Name']) ? $product['Name'] : 'Product';
$available = isset($product['StockQuantity']) ? (int)$product['StockQuantity'] : 0;
$basePrice = isset($product['Price']) ? round((float)$product['Price'], 2) : 0;
$price = $client->getEffectiveProductPrice($productId, $basePrice);

if ($available <= 0) {
    echo json_encode(array('status' => 'error', 'message' => 'Out of stock'));
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$inCart = isset($_SESSION['cart'][$productId]) ? (int)$_SESSION['cart'][$productId]['quantity'] : 0;
if ($inCart >= $available) {
    echo json_encode(array(
        'status' => 'error',
        'message' => "You already added the maximum available quantity ($available)."
    ));
    exit;
}

if (!isset($_SESSION['cart'][$productId])) {
    $_SESSION['cart'][$productId] = array(
        'id' => $productId,
        'name' => $name,
        'quantity' => 1,
        'itemprice' => $price,
        'itemTotal' => $price
    );
    $message = 'Product added to the cart.';
} else {
    $newQty = $inCart + 1;
    $_SESSION['cart'][$productId]['itemprice'] = $price;
    $_SESSION['cart'][$productId]['quantity'] = $newQty;
    $_SESSION['cart'][$productId]['itemTotal'] = round($newQty * $price, 2);
    $message = 'Quantity increased successfully.';
}

$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartCount += (int)$item['quantity'];
}

$remainingStock = $available - (int)$_SESSION['cart'][$productId]['quantity'];

echo json_encode(array(
    'status' => 'success',
    'message' => $message,
    'cartCount' => $cartCount,
    'item' => $_SESSION['cart'][$productId],
    'remainingStock' => $remainingStock
));
?>
