<?php
header('Content-Type: application/json');

require_once("../class/products.class.php");

$products = new products();

if ($_POST) {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $category_id = isset($_POST['category_id']) ? $_POST['category_id'] : '';
    $subcategory_id = isset($_POST['subcategory_id']) ? $_POST['subcategory_id'] : '';
    $price = isset($_POST['price']) ? $_POST['price'] : '';
    $color = isset($_POST['color']) ? trim($_POST['color']) : '';
    $stock_quantity = isset($_POST['stock_quantity']) ? $_POST['stock_quantity'] : '';
    $images = isset($_FILES['images']) ? $_FILES['images'] : null;
    
    // Validate required fields
    if(empty($name) || empty($category_id) || empty($subcategory_id) || empty($price) || empty($stock_quantity)) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Name, Category, Subcategory, Price, and Stock Quantity are required'
        ));
        exit;
    }
    
    // Check for duplicate product name (case-insensitive)
    $prod = $products->getproduct($name);
    
    if (!empty($prod) && is_array($prod) && count($prod) > 0) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'A product with this name already exists'
        ));
        exit;
    }
    
    // Insert the product
    $product_id = $products->insertproducts($name, $description, $category_id, $subcategory_id, $price, $color, $stock_quantity);
    
    if(!$product_id || $product_id <= 0) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Failed to add product. Please try again.'
        ));
        exit;
    }
    
    // Process uploaded images if any
    $image_count = 0;
    $errors = array();
    
    if($images && !empty($images['name'][0])) {
        foreach ($images['name'] as $k => $value) {
            if(empty($value)) continue;
            
            $validExtensions = array("jpg", "jpeg", "png");
            $extension = strtolower(pathinfo($images["name"][$k], PATHINFO_EXTENSION));

            if (in_array($extension, $validExtensions)) {
                try {
                    $image_name = $products->movemultiplefiles($images, $k);
                    if($image_name) {
                        $products->insertimage($image_name, $product_id);
                        $image_count++;
                    }
                } catch(Exception $e) {
                    $errors[] = "Failed to upload image: " . $images["name"][$k];
                }
            } else {
                $errors[] = "Invalid file type for: " . $images["name"][$k] . " (only .jpg, .jpeg, .png allowed)";
            }
        }
    }
    
    $message = 'Product added successfully';
    if($image_count > 0) {
        $message .= " with $image_count image(s)";
    }
    if(!empty($errors)) {
        $message .= ". Warnings: " . implode(", ", $errors);
    }
    
    echo json_encode(array(
        'status' => 'success',
        'message' => $message
    ));
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

