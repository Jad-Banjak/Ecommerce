<?php
header('Content-Type: application/json');

require_once("../class/bundleitems.class.php");

$bundleitems = new bundleitems();

if ($_POST) {
    $item_id = isset($_POST['item_id']) ? $_POST['item_id'] : '';
    $bundle_id = isset($_POST['bundle_id']) ? $_POST['bundle_id'] : '';
    $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : '';
    $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : '';

    if(empty($item_id) || empty($bundle_id) || empty($product_id) || empty($quantity)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'All fields are required'
        ));
        exit;
    }

    // Check if this bundle-item combination already exists (excluding current item)
    $existing = $bundleitems->checkbundleitem($bundle_id, $product_id, $item_id);
    if($existing && count($existing) > 0){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'This product is already in this bundle'
        ));
        exit;
    }

    $result = $bundleitems->updatebundleitem($item_id, $bundle_id, $product_id, $quantity);

    $response = array(
        'status' => 'success',
        'message' => 'Bundle item updated successfully'
    );

    echo json_encode($response);
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

