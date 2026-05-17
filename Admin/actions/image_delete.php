<?php
header('Content-Type: application/json');

require_once("../class/products.class.php");
$products = new products();

if ($_POST) {
    $id = isset($_POST['image_id']) ? $_POST['image_id'] : '';
    
    if(empty($id)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Image ID is required'
        ));
        exit;
    }
    
    $image = $products->deleteimage($id);
    if ($image > 0) {
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Image deleted successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You can not delete this image'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>