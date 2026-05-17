<?php
header('Content-Type: application/json');

if($_POST){
    require_once('../class/coupons.class.php');
    $coupon_id = isset($_POST['coupon_id']) ? $_POST['coupon_id'] : '';
    
    if(empty($coupon_id)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Coupon ID is required'
        ));
        exit;
    }
    
    $coupons = new coupons();
    $delete = $coupons->deletecoupon($coupon_id);
    
    if($delete > 0){
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Coupon deleted successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You can not delete this coupon'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

