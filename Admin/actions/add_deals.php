<?php
header('Content-Type: application/json');

require_once("../class/deals.class.php");

$deals = new deals();

if ($_POST) {
    $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : '';
    $discount_percentage = isset($_POST['discount_percentage']) ? $_POST['discount_percentage'] : '';
    $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
    $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';
    $is_active = isset($_POST['is_active']) ? $_POST['is_active'] : '0';
    $images = isset($_FILES['images']) ? $_FILES['images'] : null;
    
    if(empty($product_id) || empty($discount_percentage) || empty($start_date) || empty($end_date)) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'All required fields must be filled'
        ));
        exit;
    }
    
    $deal_id = $deals->insertdeal($product_id, $discount_percentage, $start_date, $end_date, $is_active);
    
    if(!$deal_id || $deal_id <= 0) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Failed to add deal. Please try again.'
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
                    $image_name = $deals->movemultiplefiles($images, $k);
                    if($image_name) {
                        $deals->insertimage($image_name, $product_id);
                        $image_count++;
                    }
                } catch(Exception $e) {
                    $errors[] = "Failed to upload image: " . $images["name"][$k];
                }
            } else {
                $errors[] = "Invalid file type for: " . $images["name"][$k];
            }
        }
    }
    
    $message = 'Deal added successfully';
    if($image_count > 0) {
        $message .= " with $image_count image(s)";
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

