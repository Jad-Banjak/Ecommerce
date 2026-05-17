<?php
header('Content-Type: application/json');

require_once("../class/orders.class.php");

$orders = new orders();

if ($_POST) {
    $order_id = isset($_POST['order_id']) ? $_POST['order_id'] : '';
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';
    
    if(empty($order_id) || empty($status)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Order ID and Status are required'
        ));
        exit;
    }
    
    $valid_statuses = array('pending', 'preparing', 'out for delivery', 'delivered');
    if(!in_array(strtolower($status), $valid_statuses)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Invalid status'
        ));
        exit;
    }
    
    $result = $orders->updateorderstatus($order_id, $status);
    
    if($result >= 0){
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Order status updated successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Failed to update order status'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

