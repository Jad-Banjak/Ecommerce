<?php
header('Content-Type: application/json');

if($_POST){
    require_once('../class/bundles.class.php');
    $bundle_id = isset($_POST['bundle_id']) ? $_POST['bundle_id'] : '';
    
    if(empty($bundle_id)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Bundle ID is required'
        ));
        exit;
    }
    
    $bundles = new bundles();
    $delete = $bundles->deletebundle($bundle_id);
    
    if($delete > 0){
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Bundle deleted successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You can not delete this bundle'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

