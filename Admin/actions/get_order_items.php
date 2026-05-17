<?php
header('Content-Type: application/json');

require_once("../class/orders.class.php");

$orders = new orders();

if ($_POST) {
    $order_id = isset($_POST['order_id']) ? $_POST['order_id'] : '';
    
    if(empty($order_id)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Order ID is required'
        ));
        exit;
    }
    
    $items = $orders->getorderitems($order_id);
    
    echo json_encode(array(
        'status' => 'success',
        'data' => $items
    ));
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

