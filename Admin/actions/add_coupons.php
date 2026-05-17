<?php
header('Content-Type: application/json');

require_once("../class/coupons.class.php");

$coupons = new coupons();

if ($_POST) {
    try {
        $coupon_code = isset($_POST['coupon_code']) ? trim($_POST['coupon_code']) : '';
        $discount_percentage = isset($_POST['discount_percentage']) ? $_POST['discount_percentage'] : '';
        $expiry_date = isset($_POST['expiry_date']) ? $_POST['expiry_date'] : '';
        $is_active = isset($_POST['is_active']) ? $_POST['is_active'] : '0';
        $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : '';
        $usage_limit = isset($_POST['usage_limit']) ? $_POST['usage_limit'] : '0';
        
        if(empty($coupon_code) || empty($discount_percentage) || empty($expiry_date)) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Coupon Code, Discount Percentage, and Expiry Date are required'
            ));
            exit;
        }

        if($usage_limit === '' || !is_numeric($usage_limit) || (int)$usage_limit < 0){
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Usage limit must be a valid number (0 or more)'
            ));
            exit;
        }
        
        // Check for duplicate coupon code
        $existing = $coupons->checkcoupon($coupon_code);
        if($existing && count($existing) > 0){
            echo json_encode(array(
                'status' => 'error',
                'message' => 'A coupon with this code already exists'
            ));
            exit;
        }
        
        $coupon_id = $coupons->insertcoupon($coupon_code, $discount_percentage, $expiry_date, $is_active, $product_id, $usage_limit);
        
        if(!$coupon_id || $coupon_id <= 0) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Failed to add coupon. Please try again.'
            ));
            exit;
        }
        
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Coupon added successfully'
        ));
    } catch (Exception $e) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Error: ' . $e->getMessage()
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

