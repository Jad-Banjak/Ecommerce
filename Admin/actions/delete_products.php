<?php
header('Content-Type: application/json');

if($_POST){
    require_once('../class/products.class.php');
    $prod_id = isset($_POST['prod_id']) ? $_POST['prod_id'] : '';
    
    if(empty($prod_id)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Product ID is required'
        ));
        exit;
    }
    
    $products = new products();
    try {
        $delete = $products->deleteproducts($prod_id);
        
        if($delete > 0){
            echo json_encode(array(
                'status' => 'success',
                'message' => 'Product deleted successfully'
            ));
        } else {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'You can not delete this product'
            ));
        }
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

