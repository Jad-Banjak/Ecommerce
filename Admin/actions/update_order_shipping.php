<?php
header('Content-Type: application/json');
require_once("../class/orders.class.php");

$orders = new orders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(array('status' => 'error', 'message' => 'Invalid request'));
    exit;
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$shipping_method_id = isset($_POST['shipping_method_id']) ? (int)$_POST['shipping_method_id'] : 0;

if ($order_id <= 0 || $shipping_method_id <= 0) {
    echo json_encode(array('status' => 'error', 'message' => 'Order and shipping method are required'));
    exit;
}

try {
    $result = $orders->updateordershippingmethod($order_id, $shipping_method_id);
    if ($result) {
        echo json_encode(array('status' => 'success', 'message' => 'Shipping method assigned successfully'));
    } else {
        echo json_encode(array('status' => 'error', 'message' => 'Could not assign shipping method'));
    }
} catch (Exception $e) {
    echo json_encode(array('status' => 'error', 'message' => $e->getMessage()));
}
?>
