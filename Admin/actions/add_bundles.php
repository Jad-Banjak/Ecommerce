<?php
header('Content-Type: application/json');

require_once("../class/bundles.class.php");
require_once("../class/bundleitems.class.php");

$bundles = new bundles();
$bundleitems = new bundleitems();

if ($_POST) {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $bundle_price = isset($_POST['bundle_price']) ? $_POST['bundle_price'] : '';
    $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
    $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';
    $is_active = isset($_POST['is_active']) ? $_POST['is_active'] : '0';
    $products = isset($_POST['products']) ? $_POST['products'] : array();
    $images = isset($_FILES['images']) ? $_FILES['images'] : null;
    
    if(empty($name) || empty($bundle_price) || empty($start_date) || empty($end_date)) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'All required fields must be filled'
        ));
        exit;
    }
    
    // Validate at least 2 products selected
    if(empty($products) || !is_array($products) || count($products) < 2) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Please select at least 2 products'
        ));
        exit;
    }
    
    // Check for duplicate bundle name
    $existing = $bundles->checkbundle($name);
    if($existing && count($existing) > 0){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'A bundle with this name already exists'
        ));
        exit;
    }
    
    $bundle_id = $bundles->insertbundle($name, $bundle_price, $start_date, $end_date, $is_active);
    
    if(!$bundle_id || $bundle_id <= 0) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Failed to add bundle. Please try again.'
        ));
        exit;
    }
    
    // Create BundleItems for selected products
    $items_created = 0;
    foreach($products as $prod_id) {
        if(!empty($prod_id)) {
            $bundles->insertbundleitem($bundle_id, $prod_id, 1);
            $items_created++;
        }
    }

    // Upload images and save as bundle image (not product image)
    $image_count = 0;
    if($images && !empty($images['name'][0])) {
        foreach ($images['name'] as $k => $value) {
            if(empty($value)) continue;
            
            $validExtensions = array("jpg", "jpeg", "png");
            $extension = strtolower(pathinfo($images["name"][$k], PATHINFO_EXTENSION));

            if (in_array($extension, $validExtensions)) {
                try {
                    $image_name = $bundles->movemultiplefiles($images, $k);
                    if($image_name) {
                        $bundles->upsertbundleimage($bundle_id, $image_name);
                        $image_count++;
                        break; // Keep one primary image per bundle
                    }
                } catch(Exception $e) {
                    // Continue even if one upload fails
                }
            }
        }
    }
    
    $message = "Bundle added successfully with $items_created product(s)";
    if($image_count > 0) {
        $message .= " and $image_count image(s)";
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

