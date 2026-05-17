<?php
header('Content-Type: application/json');

if ($_POST) {
    require_once('../class/products.class.php');
    $category_id = isset($_POST['category_id']) ? trim($_POST['category_id']) : '';

    if (empty($category_id)) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Category is required',
            'subcategories' => array()
        ));
        exit;
    }

    $products = new products();
    $subcategories = $products->getsubcategoriesbycategory($category_id);

    echo json_encode(array(
        'status' => 'success',
        'subcategories' => $subcategories
    ));
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received',
        'subcategories' => array()
    ));
}
?>
