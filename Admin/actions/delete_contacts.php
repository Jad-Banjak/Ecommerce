<?php
header('Content-Type: application/json');

if($_POST){
    require_once('../class/contacts.class.php');
    $contact_id = isset($_POST['contact_id']) ? $_POST['contact_id'] : '';
    
    if(empty($contact_id)){
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Contact ID is required'
        ));
        exit;
    }
    
    $contacts = new contacts();
    $delete = $contacts->deletecontact($contact_id);
    
    if($delete > 0){
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Contact deleted successfully'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'You can not delete this contact'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'No data received'
    ));
}
?>
