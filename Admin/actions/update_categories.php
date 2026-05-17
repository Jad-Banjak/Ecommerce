<?php
header('Content-Type: application/json');

if ($_POST) {
    try {
        require_once('../class/categories.class.php');
        
        $cat_id = isset($_POST['cat_id']) ? trim($_POST['cat_id']) : '';
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $subcategories_input = isset($_POST['subcategories']) ? trim($_POST['subcategories']) : '';
        
        if(empty($cat_id) || empty($name)) {
            echo json_encode(array('status' => 'error', 'message' => 'Category name is required'));
            exit;
        }
        
        $category = new categories;
        
        $existing_category = $category->checkupdatecategories($cat_id, $name);
        if ($existing_category && count($existing_category) > 0) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Category already exists. Please choose a different category name'
            ));
            exit;
        }

        $current = $category->getcategorybyid($cat_id);
        $image_name = (is_array($current) && isset($current['ImageName'])) ? $current['ImageName'] : null;

        if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
            $validExtensions = array("jpg", "jpeg", "png");
            $extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

            if (!in_array($extension, $validExtensions)) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Invalid image type. Only .jpg, .jpeg, .png allowed'
                ));
                exit;
            }

            $single_file = array(
                'name' => array($_FILES['image']['name']),
                'tmp_name' => array($_FILES['image']['tmp_name'])
            );
            $image_name = $category->movemultiplefiles($single_file, 0);
        }

        $category->updatecategories($cat_id, $name, $image_name);

        $category->deletesubcategoriesbycategoryid($cat_id);
        if($subcategories_input !== ''){
            $subcategories = array_filter(array_map('trim', explode(',', $subcategories_input)));
            $subcategories = array_unique($subcategories);
            foreach($subcategories as $subcategory_name){
                if($subcategory_name !== ''){
                    $category->insertsubcategory($cat_id, $subcategory_name);
                }
            }
        }

        echo json_encode(array(
            'status' => 'success',
            'message' => 'Category updated successfully'
        ));
    } catch (Exception $e) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Error: ' . $e->getMessage()
        ));
    }
} else {
    echo json_encode(array('status' => 'error', 'message' => 'No data received'));
}
?>

