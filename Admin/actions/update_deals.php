<?php
header('Content-Type: application/json');

require_once("../class/deals.class.php");

$deals = new deals();

if ($_POST) {
    $deal_id = isset($_POST['deal_id']) ? $_POST['deal_id'] : '';
    $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : '';
    $discount_percentage = isset($_POST['discount_percentage']) ? $_POST['discount_percentage'] : '';
    $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
    $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';
    $is_active = isset($_POST['is_active']) ? $_POST['is_active'] : '0';
    $images = isset($_FILES['images']) ? $_FILES['images'] : null;

    if(empty($deal_id) || empty($product_id) || empty($discount_percentage) || empty($start_date) || empty($end_date)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'All required fields must be filled'
        ));
        exit;
    }

    $result = $deals->updatedeal($deal_id, $product_id, $discount_percentage, $start_date, $end_date, $is_active);

    // Process uploaded images if any
    if ($images && !empty($images['name'][0])) {
        foreach ($images['name'] as $k => $value) {
            $validExtensions = array("jpg", "jpeg", "png");
            $extension = strtolower(pathinfo($images["name"][$k], PATHINFO_EXTENSION));

            if (in_array($extension, $validExtensions)) {
                $image_name = $deals->movemultiplefiles($images, $k);
                if ($image_name !== false) {
                    $deals->insertimage($image_name, $product_id);
                }
            }
        }
    }

    $response = array(
        'status' => 'success',
        'message' => 'Deal updated successfully'
    );

    echo json_encode($response);
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

