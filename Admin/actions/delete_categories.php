<?php
header('Content-Type: application/json');

if($_POST){
    require_once('../class/categories.class.php');
    $cat_id = isset($_POST['cat_id']) ? $_POST['cat_id'] : '';
    
    if(empty($cat_id)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Category ID is required'
        ));
        exit;
    }
    
    $category = new categories;
    $delete = $category->deletecategories($cat_id);
    
    if($delete > 0){
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Category deleted successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You can not delete this category'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

