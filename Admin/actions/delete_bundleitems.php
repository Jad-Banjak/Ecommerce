<?php
header('Content-Type: application/json');

if($_POST){
    require_once('../class/bundleitems.class.php');
    $item_id = isset($_POST['item_id']) ? $_POST['item_id'] : '';
    
    if(empty($item_id)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Bundle Item ID is required'
        ));
        exit;
    }
    
    $bundleitems = new bundleitems();
    $delete = $bundleitems->deletebundleitem($item_id);
    
    if($delete > 0){
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Bundle item deleted successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You can not delete this bundle item'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

