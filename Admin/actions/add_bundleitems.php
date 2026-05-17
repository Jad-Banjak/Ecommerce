<?php
header('Content-Type: application/json');

require_once("../class/bundleitems.class.php");

$bundleitems = new bundleitems();

if ($_POST) {
    $bundle_id = isset($_POST['bundle_id']) ? $_POST['bundle_id'] : '';
    $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : '';
    $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : '';
    
    if(empty($bundle_id) || empty($product_id) || empty($quantity)) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'All fields are required'
        ));
        exit;
    }
    
    // Check if this bundle-item combination already exists
    $existing = $bundleitems->checkbundleitem($bundle_id, $product_id);
    if($existing && count($existing) > 0){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'This product is already in this bundle'
        ));
        exit;
    }
    
    $item_id = $bundleitems->insertbundleitem($bundle_id, $product_id, $quantity);
    
    if(!$item_id || $item_id <= 0) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Failed to add bundle item. Please try again.'
        ));
        exit;
    }
    
    echo json_encode(array(
        'status' => 'success',
        'message' => 'Bundle item added successfully'
    ));
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

