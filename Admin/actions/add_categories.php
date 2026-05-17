<?php
header('Content-Type: application/json');

if($_POST){
    require_once('../class/categories.class.php');
    
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $subcategories_input = isset($_POST['subcategories']) ? trim($_POST['subcategories']) : '';
    $image_name = null;
    
    if(empty($name)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Name is required'
        ));
        exit;
    }
    
    $category = new categories;
    $cat = $category->checkcategories($name);
    
    if($cat && count($cat) > 0){
        $response = array(
            'status' => 'error',
            'message' => 'The name of the category already exists',
        );
    } else {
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

        $insert = $category->insertcategories($name, $image_name);
        if($insert){
            if($subcategories_input !== ''){
                $subcategories = array_filter(array_map('trim', explode(',', $subcategories_input)));
                $subcategories = array_unique($subcategories);
                foreach($subcategories as $subcategory_name){
                    if($subcategory_name !== ''){
                        $category->insertsubcategory($insert, $subcategory_name);
                    }
                }
            }
            $response = array(
                'status' => 'success',
                'message' => 'Category added successfully'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Failed to add category'
            );
        }
    }
    
    echo json_encode($response);
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>

