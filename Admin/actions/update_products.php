<?php
header('Content-Type: application/json');
require_once("../class/products.class.php");

$products = new products();

if ($_POST) {
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $category_id = isset($_POST['category_id']) ? $_POST['category_id'] : '';
    $subcategory_id = isset($_POST['subcategory_id']) ? $_POST['subcategory_id'] : '';
    $price = isset($_POST['price']) ? $_POST['price'] : '';
    $color = isset($_POST['color']) ? trim($_POST['color']) : '';
    $stock_quantity = isset($_POST['stock_quantity']) ? $_POST['stock_quantity'] : '';
    $images = isset($_FILES['images']) ? $_FILES['images'] : null;

    if(empty($id) || empty($name) || empty($category_id) || empty($subcategory_id) || empty($price) || empty($stock_quantity)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Required fields are missing'
        ));
        exit;
    }

    $prod = $products->getproductss($name, $id);

    if ($prod && count($prod) > 0) {
        $response = array(
            'status' => 'error',
            'message' => 'The name of the product already exists'
        );
    } else {
        $product = $products->updateproducts($id, $name, $description, $category_id, $subcategory_id, $price, $color, $stock_quantity);

        // Check if any images were uploaded
        if ($images && !empty($images['name'][0])) {
            foreach ($images['name'] as $k => $value) {
                $validExtensions = array("jpg", "jpeg", "png");
                $extension = strtolower(pathinfo($images["name"][$k], PATHINFO_EXTENSION));

                if (in_array($extension, $validExtensions)) {
                    $image_name = $products->movemultiplefiles($images, $k);
                    if ($image_name !== false) {
                        $products->insertimage($image_name, $id);
                    } else {
                        $response = array(
                            'status' => 'error',
                            'message' => 'Failed to move file or invalid file type.'
                        );
                        header('Content-Type: application/json');
                        echo json_encode($response);
                        exit;
                    }
                } else {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid file type. Please upload only images with .jpg, .jpeg, or .png extensions.'
                    );
                    header('Content-Type: application/json');
                    echo json_encode($response);
                    exit;
                }
            }
        }

        $response = array(
            'status' => 'success',
            'message' => 'Product updated successfully'
        );
    }

    echo json_encode($response);
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

