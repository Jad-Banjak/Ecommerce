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
    
    $delete = $orders->deleteorder($order_id);
    
    if($delete > 0){
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Order deleted successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You can not delete this order'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

