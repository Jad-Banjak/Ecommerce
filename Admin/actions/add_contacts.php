<?php
header('Content-Type: application/json');

require_once("../class/contacts.class.php");

$contacts = new contacts();

if ($_POST) {
    try {
        $call_us = isset($_POST['call_us']) ? trim($_POST['call_us']) : '';
        $address = isset($_POST['address']) ? trim($_POST['address']) : '';
        $instagram = isset($_POST['instagram']) ? trim($_POST['instagram']) : '';
        $facebook = isset($_POST['facebook']) ? trim($_POST['facebook']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $shipping = isset($_POST['shipping']) ? trim($_POST['shipping']) : '0';
        $about = isset($_POST['about']) ? trim($_POST['about']) : '';
        $logo = null;
        $about_image = null;

        if (empty($call_us) || empty($address) || empty($email)) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Call us, Address, and Email are required'
            ));
            exit;
        }

        if (!is_numeric($shipping) || (float)$shipping < 0) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Shipping price must be a valid non-negative number'
            ));
            exit;
        }

        if (isset($_FILES['logo']) && !empty($_FILES['logo']['name'])) {
            $validExtensions = array("jpg", "jpeg", "png");
            $extension = strtolower(pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION));
            if (!in_array($extension, $validExtensions)) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Invalid logo type. Only .jpg, .jpeg, .png allowed'
                ));
                exit;
            }

            $single_file = array(
                'name' => array($_FILES['logo']['name']),
                'tmp_name' => array($_FILES['logo']['tmp_name'])
            );
            $logo = $contacts->movemultiplefiles($single_file, 0);
        }

        if (isset($_FILES['about_image']) && !empty($_FILES['about_image']['name'])) {
            $validExtensions = array("jpg", "jpeg", "png");
            $extension = strtolower(pathinfo($_FILES["about_image"]["name"], PATHINFO_EXTENSION));
            if (!in_array($extension, $validExtensions)) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Invalid about image type. Only .jpg, .jpeg, .png allowed'
                ));
                exit;
            }

            $single_file = array(
                'name' => array($_FILES['about_image']['name']),
                'tmp_name' => array($_FILES['about_image']['tmp_name'])
            );
            $about_image = $contacts->movemultiplefiles($single_file, 0);
        }

        $insert = $contacts->insertcontact($logo, $call_us, $address, $instagram, $facebook, $email, $shipping, $about_image, $about);
        if ($insert && $insert > 0) {
            echo json_encode(array(
                'status' => 'success',
                'message' => 'Contact added successfully'
            ));
        } else {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Failed to add contact'
            ));
        }
    } catch (Exception $e) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Error: ' . $e->getMessage()
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>
