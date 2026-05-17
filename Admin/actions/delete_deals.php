<?php
header('Content-Type: application/json');

if($_POST){
    require_once('../class/deals.class.php');
    $deal_id = isset($_POST['deal_id']) ? $_POST['deal_id'] : '';
    
    if(empty($deal_id)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Deal ID is required'
        ));
        exit;
    }
    
    $deals = new deals();
    $delete = $deals->deletedeal($deal_id);
    
    if($delete > 0){
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Deal deleted successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You can not delete this deal'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

