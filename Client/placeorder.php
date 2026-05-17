<?php
session_start();
require_once('class/client.class.php');
header('Content-Type: application/json');

$orderss = new clientData();
$response = array('status' => 'error', 'message' => 'Invalid request');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(array('status' => 'error', 'message' => 'Please login first.'));
    exit;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo json_encode(array('status' => 'error', 'message' => 'Your cart is empty.'));
    exit;
}

try {
    $fname = isset($_POST['fname']) ? trim($_POST['fname']) : '';
    $lname = isset($_POST['lname']) ? trim($_POST['lname']) : '';
    $names = trim($fname . ' ' . $lname);
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $country = isset($_POST['country']) ? trim($_POST['country']) : '';
    $id = isset($_POST['id']) ? (int)$_POST['id'] : (int)$_SESSION['user_id'];
    $city = isset($_POST['city']) ? trim($_POST['city']) : '';
    $payment = isset($_POST['payment']) ? trim($_POST['payment']) : 'Direct Check';
    $zip = isset($_POST['zipcode']) ? trim($_POST['zipcode']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $missing = array();
    if ($fname === '') $missing[] = 'first name';
    if ($lname === '') $missing[] = 'last name';
    if ($email === '') $missing[] = 'email';
    if ($address === '') $missing[] = 'address';
    if ($country === '') $missing[] = 'country';
    if ($city === '') $missing[] = 'city';
    if ($zip === '') $missing[] = 'ZIP code';

    if (!empty($missing)) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Please complete: ' . implode(', ', $missing) . '.'
        ));
        exit;
    }

    // Persist latest contact/address info to customer profile for admin order details.
    $orderss->updateCustomerProfile($id, $fname, $lname, $email, $phone, $address, $city, $zip);

    $ship = $orderss->selectallconf();
    $shipping = isset($ship[0]['shipping']) ? (float)$ship[0]['shipping'] : 0.0;

    $subtotal = 0.0;
    foreach ($_SESSION['cart'] as $row) {
        $price = isset($row['itemprice']) ? (float)$row['itemprice'] : 0.0;
        $qty = isset($row['quantity']) ? (int)$row['quantity'] : 0;
        $subtotal += ($price * $qty);
    }

    $discountSession = isset($_SESSION['coupon_discount']) ? (float)$_SESSION['coupon_discount'] : 0.0;
    $discountValue = ($discountSession > 1) ? (($subtotal * $discountSession) / 100) : ($subtotal * $discountSession);
    $total = max(0, $subtotal - $discountValue + $shipping);

    $order = $orderss->insertorder($id, $country, $city, $zip, $address, $names, $email, $phone, $total, $discountValue, $shipping, $payment);
    $orderId = (int)$order;
    if ($orderId <= 0) {
        $orderId = (int)$orderss->resolveLatestOrderId($id, $total);
    }

    if ($orderId <= 0) {
        echo json_encode(array('status' => 'error', 'message' => 'Error placing the order.'));
        exit;
    }

    $insertedItems = 0;
    foreach ($_SESSION['cart'] as $item) {
        $itemType = isset($item['type']) ? (string)$item['type'] : 'product';

        if ($itemType === 'bundle') {
            $bundleQty = isset($item['quantity']) ? (int)$item['quantity'] : 0;
            $bundleUnitPrice = isset($item['itemprice']) ? (float)$item['itemprice'] : 0.0;
            $bundleItems = isset($item['bundle_items']) && is_array($item['bundle_items']) ? $item['bundle_items'] : array();
            if ($bundleQty <= 0 || empty($bundleItems)) {
                continue;
            }

            $totalUnitsInBundle = 0;
            foreach ($bundleItems as $bundleItem) {
                $q = isset($bundleItem['Quantity']) ? max(1, (int)$bundleItem['Quantity']) : 1;
                $totalUnitsInBundle += $q;
            }
            if ($totalUnitsInBundle <= 0) {
                $totalUnitsInBundle = 1;
            }

            $perUnitBundlePrice = $bundleUnitPrice / $totalUnitsInBundle;
            foreach ($bundleItems as $bundleItem) {
                $product_id = isset($bundleItem['ProductID']) ? (int)$bundleItem['ProductID'] : 0;
                $itemBundleQty = isset($bundleItem['Quantity']) ? max(1, (int)$bundleItem['Quantity']) : 1;
                $finalQty = $bundleQty * $itemBundleQty;
                if ($product_id <= 0 || $finalQty <= 0) {
                    continue;
                }

                $price = round($perUnitBundlePrice, 2);
                $sub_total = round($price * $finalQty, 2);
                $name = isset($bundleItem['ProductName']) ? $bundleItem['ProductName'] : '';

                $orderss->updatequantity($product_id, $finalQty);
                $detailResult = $orderss->insertorderdetails($product_id, $price, $sub_total, $finalQty, $name, $orderId);
                if ($detailResult !== false) {
                    $insertedItems++;
                }
            }
            continue;
        }

        $product_id = isset($item['id']) ? (int)$item['id'] : 0;
        $price = isset($item['itemprice']) ? (float)$item['itemprice'] : 0.0;
        $sub_total = isset($item['itemTotal']) ? (float)$item['itemTotal'] : 0.0;
        $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
        $name = isset($item['name']) ? $item['name'] : '';

        if ($product_id <= 0 || $quantity <= 0) {
            continue;
        }

        $orderss->updatequantity($product_id, $quantity);
        $detailResult = $orderss->insertorderdetails($product_id, $price, $sub_total, $quantity, $name, $orderId);
        if ($detailResult !== false) {
            $insertedItems++;
        }
    }

    if ($insertedItems <= 0) {
        echo json_encode(array('status' => 'error', 'message' => 'Order saved but no products were linked. Please contact support.'));
        exit;
    }

    if (isset($_SESSION['coupon_id']) && !empty($_SESSION['coupon_id'])) {
        $couponId = (int)$_SESSION['coupon_id'];
        $clientId = (int)$_SESSION['user_id'];
        $orderss->decrementCouponLimit($couponId);
        $orderss->insertCouponUsage($couponId, $clientId);
    }

    unset($_SESSION['cart']);
    unset($_SESSION['theordertotal']);
    unset($_SESSION['shipping']);
    unset($_SESSION['thesubtotal']);
    unset($_SESSION['thediscount']);
    unset($_SESSION['theshipping']);
    unset($_SESSION['coupon_discount']);
    unset($_SESSION['coupon_id']);
    unset($_SESSION['limits']);

    echo json_encode(array('status' => 'success', 'message' => 'Order placed successfully.'));
    exit;
} catch (Exception $e) {
    echo json_encode(array('status' => 'error', 'message' => 'Checkout failed: ' . $e->getMessage()));
    exit;
}
?>
