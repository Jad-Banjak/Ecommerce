<?php
session_start();
require_once('../class/client.class.php');
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(array('status' => 'error', 'message' => 'Please login first'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['bundle_id'])) {
    echo json_encode(array('status' => 'error', 'message' => 'Invalid request'));
    exit;
}

$bundleId = (int)$_POST['bundle_id'];
$client = new clientData();
$bundle = $client->getBundleById($bundleId);
$bundleItems = $client->getBundleItems($bundleId);

if (!$bundle) {
    echo json_encode(array('status' => 'error', 'message' => 'Bundle not found'));
    exit;
}

if (empty($bundleItems)) {
    echo json_encode(array('status' => 'error', 'message' => 'Bundle has no products'));
    exit;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$bundleKey = 'bundle_' . $bundleId;
$bundleQtyToAdd = 1;
$bundleUnitPrice = isset($bundle['BundlePrice']) ? round((float)$bundle['BundlePrice'], 2) : 0.0;
$currentQty = isset($_SESSION['cart'][$bundleKey]) ? (int)$_SESSION['cart'][$bundleKey]['quantity'] : 0;
$targetQty = $currentQty + $bundleQtyToAdd;

// Validate stock availability for the full bundle quantity target.
$limitedCount = 0;
foreach ($bundleItems as $bundleItem) {
    $productId = isset($bundleItem['ProductID']) ? (int)$bundleItem['ProductID'] : 0;
    $bundleQty = isset($bundleItem['Quantity']) ? max(1, (int)$bundleItem['Quantity']) : 1;
    if ($productId <= 0) {
        continue;
    }

    $product = $client->selectProductById($productId);
    if (!$product) {
        continue;
    }

    $name = isset($product['Name']) ? $product['Name'] : 'Product';
    $available = isset($product['StockQuantity']) ? (int)$product['StockQuantity'] : 0;
    $price = isset($product['Price']) ? round((float)$product['Price'], 2) : 0;
    if ($available <= 0) {
        $limitedCount++;
        continue;
    }

    $requiredForBundles = $bundleQty * $targetQty;
    if ($requiredForBundles > $available) {
        $limitedCount++;
    }
}

if ($limitedCount > 0) {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'Bundle could not be added due to stock limits.'
    ));
    exit;
}

$_SESSION['cart'][$bundleKey] = array(
    'id' => $bundleKey,
    'name' => (isset($bundle['Name']) ? $bundle['Name'] : 'Bundle') . ' (Bundle)',
    'quantity' => $targetQty,
    'itemprice' => $bundleUnitPrice,
    'itemTotal' => round($targetQty * $bundleUnitPrice, 2),
    'type' => 'bundle',
    'bundle_id' => $bundleId,
    'bundle_items' => $bundleItems
);

$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartCount += (int)$item['quantity'];
}

echo json_encode(array(
    'status' => 'success',
    'message' => 'Bundle added to cart with bundle price.',
    'cartCount' => $cartCount
));
?>
